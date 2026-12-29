@inject('adminNotifService', 'App\Services\AdminNotificationService')

@php
    $userId = auth()->id();
    $allNotifs = $adminNotifService->getNotifications($userId);
    $actionCount = $adminNotifService->getActionRequiredCount($userId);
    $unreadCount = $adminNotifService->getUnreadCount($userId);
    $readIds = $adminNotifService->getReadNotificationIds($userId);
@endphp

<!-- Audio Element for Crystal Concierge Chime -->
<audio id="heliosNotifAudio" src="{{ asset('sounds/notification.wav') }}" preload="auto"></audio>

<script>
// Define manager immediately on window so it's always ready when Alpine mounts
window.adminNotificationManager = function(initialNotifs, initialActionCount, initialUnreadCount, initialReadIds, routes, csrfToken) {
    return {
        notifOpen: false,
        filterTab: 'active', // default: show active/unread items only
        notifications: initialNotifs || [],
        actionCount: initialActionCount || 0,
        unreadCount: initialUnreadCount || 0,
        readIds: initialReadIds || [],
        alertTracker: {}, // { [notifId]: { count: 1|2, firstAlertAt: timestamp, lastAlertAt: timestamp } }
        toasts: [],
        soundEnabled: localStorage.getItem('helios_admin_notif_sound') !== 'false',
        routes: routes,
        csrfToken: csrfToken,
        pollingInterval: null,
        reminderInterval: null,
        isBellShaking: false,
        audioCtx: null,
        REMINDER_DELAY_MS: 120 * 1000, // 2 minutes between 1st and 2nd alert

        get activeNotifications() {
            return this.notifications.filter(n => !this.isRead(n.id));
        },

        get readNotifications() {
            return this.notifications.filter(n => this.isRead(n.id));
        },

        get filteredNotifications() {
            if (this.filterTab === 'active') {
                return this.activeNotifications;
            }
            if (this.filterTab === 'time') {
                return this.activeNotifications.filter(n => n.category === 'time');
            }
            if (this.filterTab === 'booking') {
                return this.activeNotifications.filter(n => n.category === 'booking');
            }
            if (this.filterTab === 'briefing') {
                return this.activeNotifications.filter(n => n.category === 'briefing');
            }
            if (this.filterTab === 'history') {
                return this.readNotifications;
            }
            return this.activeNotifications;
        },

        isRead(id) {
            return this.readIds.includes(id);
        },

        init() {
            this.loadStoredReadIds();
            this.loadAlertTracker();
            this.cleanupOldAlerts();

            // Unlock audio playback on first interaction
            const unlockAudio = () => {
                this.initAudioContext();
                const audioEl = document.getElementById('heliosNotifAudio');
                if (audioEl) {
                    audioEl.load();
                }
            };
            ['click', 'touchstart', 'keydown', 'scroll'].forEach(evt => {
                window.addEventListener(evt, unlockAudio, { once: true, passive: true });
            });

            // On initial page load:
            // Check notifications. Any notification already alerted (count >= 1) and under 2 minutes
            // will NEVER trigger again, preventing spam when switching menus or doing activities.
            setTimeout(() => {
                this.checkAllPendingAlerts();
            }, 800);

            // Real-time polling every 5 seconds
            this.pollingInterval = setInterval(() => {
                this.pollNotifications();
            }, 5000);

            // Periodic check every 15 seconds to evaluate if the 2-minute reminder (2nd alert) is due
            this.reminderInterval = setInterval(() => {
                this.checkAllPendingAlerts();
            }, 15000);
        },

        loadStoredReadIds() {
            try {
                const stored = localStorage.getItem('helios_read_notifs');
                if (stored) {
                    const parsed = JSON.parse(stored);
                    if (Array.isArray(parsed)) {
                        this.readIds = Array.from(new Set([...this.readIds, ...parsed]));
                    }
                }
            } catch (e) {}
        },

        saveStoredReadIds() {
            try {
                localStorage.setItem('helios_read_notifs', JSON.stringify(this.readIds));
            } catch (e) {}
        },

        loadAlertTracker() {
            try {
                const stored = localStorage.getItem('helios_notif_alerts');
                this.alertTracker = stored ? JSON.parse(stored) : {};
            } catch (e) {
                this.alertTracker = {};
            }
        },

        saveAlertTracker() {
            try {
                localStorage.setItem('helios_notif_alerts', JSON.stringify(this.alertTracker));
            } catch (e) {}
        },

        cleanupOldAlerts() {
            const now = Date.now();
            const maxAge = 7 * 24 * 60 * 60 * 1000; // 7 days
            let changed = false;
            for (const id in this.alertTracker) {
                if (this.alertTracker[id] && (now - this.alertTracker[id].lastAlertAt > maxAge)) {
                    delete this.alertTracker[id];
                    changed = true;
                }
            }
            if (changed) {
                this.saveAlertTracker();
            }
        },

        checkAllPendingAlerts() {
            // Process active unread notifications
            this.activeNotifications.forEach(n => {
                this.checkNotificationAlert(n);
            });
        },

        checkNotificationAlert(notif) {
            if (!notif || !notif.id) return;

            // Rule 1: If notification is already read/opened, NEVER alert!
            if (this.isRead(notif.id)) return;

            const tracker = this.alertTracker[notif.id];
            const now = Date.now();

            // Rule 2: First Alert (1st time seen - new booking, hold deadline, or briefing)
            if (!tracker || tracker.count === 0) {
                this.alertTracker[notif.id] = {
                    count: 1,
                    firstAlertAt: now,
                    lastAlertAt: now
                };
                this.saveAlertTracker();
                this.triggerToast(notif, 1);
                return;
            }

            // Rule 3: Second Alert (Reminder if not opened yet)
            // Only trigger if count is 1 AND at least 2 minutes (120s) have passed since 1st alert
            if (tracker.count === 1) {
                if (now - tracker.lastAlertAt >= this.REMINDER_DELAY_MS) {
                    this.alertTracker[notif.id].count = 2;
                    this.alertTracker[notif.id].lastAlertAt = now;
                    this.saveAlertTracker();
                    this.triggerToast(notif, 2);
                }
                return;
            }

            // Rule 4: If count >= 2, NEVER alert again! (Max 2 reached)
        },

        async markAsRead(notifId, redirectUrl = null) {
            if (!notifId) return;

            // 1. Optimistically add to readIds
            if (!this.readIds.includes(notifId)) {
                this.readIds.push(notifId);
                this.saveStoredReadIds();
            }

            // 2. Dismiss any active floating toast for this notification
            this.toasts = this.toasts.filter(t => t.id !== notifId);

            // 3. Recalculate badge counts immediately
            this.recalculateCounts();

            // 4. Send asynchronous POST to backend to persist in Cache
            try {
                fetch(this.routes.markRead, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ id: notifId })
                }).then(res => res.json()).then(data => {
                    if (data && data.status === 'success') {
                        if (data.read_ids && Array.isArray(data.read_ids)) {
                            this.readIds = Array.from(new Set([...this.readIds, ...data.read_ids]));
                            this.saveStoredReadIds();
                        }
                        if (typeof data.action_count !== 'undefined') this.actionCount = data.action_count;
                        if (typeof data.unread_count !== 'undefined') this.unreadCount = data.unread_count;
                    }
                }).catch(e => console.warn('markAsRead sync error:', e));
            } catch (e) {
                console.warn('markAsRead error:', e);
            }

            // 5. Navigate if url provided
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        },

        async markAllAsRead() {
            const unreadList = this.activeNotifications;
            if (unreadList.length === 0) return;

            const idsToMark = unreadList.map(n => n.id);
            this.readIds = Array.from(new Set([...this.readIds, ...idsToMark]));
            this.saveStoredReadIds();

            // Clear all toasts and reset counters
            this.toasts = [];
            this.actionCount = 0;
            this.unreadCount = 0;

            try {
                const response = await fetch(this.routes.markAllRead, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();
                if (data.status === 'success' && data.read_ids) {
                    this.readIds = data.read_ids;
                    this.saveStoredReadIds();
                }
            } catch (e) {
                console.warn('markAllAsRead sync error:', e);
            }
        },

        recalculateCounts() {
            const active = this.activeNotifications;
            this.unreadCount = active.length;
            this.actionCount = active.filter(n => n.urgency === 'urgent' || n.urgency === 'warning').length;
        },

        initAudioContext() {
            try {
                const AudioCtxClass = window.AudioContext || window.webkitAudioContext;
                if (!this.audioCtx && AudioCtxClass) {
                    this.audioCtx = new AudioCtxClass();
                }
                if (this.audioCtx && this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume();
                }
            } catch (e) {
                console.warn('AudioContext init error:', e);
            }
        },

        async pollNotifications() {
            if (!this.routes?.poll) return;
            try {
                const response = await fetch(this.routes.poll, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!response.ok) return;

                const data = await response.json();
                if (data.status === 'success') {
                    const incoming = data.notifications || [];
                    
                    // Sync read IDs from backend
                    if (data.read_ids && Array.isArray(data.read_ids)) {
                        this.readIds = Array.from(new Set([...this.readIds, ...data.read_ids]));
                        this.saveStoredReadIds();
                    }

                    this.notifications = incoming;
                    this.recalculateCounts();

                    // Check newly arrived or pending alerts
                    this.checkAllPendingAlerts();
                }
            } catch (e) {
                console.error('Notification polling error:', e);
            }
        },

        triggerToast(notif, alertNumber = 1) {
            if (!notif) return;

            const toastId = 'toast_' + notif.id + '_' + Date.now();
            const toastObj = {
                toastId: toastId,
                id: notif.id,
                title: notif.title,
                message: notif.message,
                badge: alertNumber === 2 ? 'PENGINGAT KE-2' : notif.badge,
                badge_class: alertNumber === 2 
                    ? 'bg-amber-500/25 text-[#F5D77F] border-amber-500/50 shadow-[0_0_10px_rgba(245,215,127,0.3)]'
                    : notif.badge_class,
                alertNumber: alertNumber,
                icon: notif.icon,
                icon_color: notif.icon_color,
                action_url: notif.action_url,
                action_label: notif.action_label,
                whatsapp_url: notif.whatsapp_url,
                whatsapp_label: notif.whatsapp_label,
                urgency: notif.urgency,
                time_label: alertNumber === 2 ? 'Pengingat Terakhir (Belum Dibuka)' : notif.time_label,
                timer: null
            };

            // Limit active toasts to max 3
            if (this.toasts.length >= 3) {
                this.toasts.shift();
            }
            this.toasts.push(toastObj);

            // Play chime sound and shake bell
            this.playNotificationSound();
            this.isBellShaking = true;
            setTimeout(() => {
                this.isBellShaking = false;
            }, 1200);

            // Auto-dismiss toast after 10 seconds
            toastObj.timer = setTimeout(() => {
                this.dismissToast(toastId);
            }, 10000);
        },

        dismissToast(toastId) {
            const target = this.toasts.find(t => t.toastId === toastId);
            if (target && target.timer) {
                clearTimeout(target.timer);
            }
            this.toasts = this.toasts.filter(t => t.toastId !== toastId);
        },

        dismissAllToasts() {
            this.toasts.forEach(t => {
                if (t.timer) clearTimeout(t.timer);
            });
            this.toasts = [];
        },

        playNotificationSound() {
            if (!this.soundEnabled) return;

            let played = false;

            // 1. Try HTML5 Audio element
            const audioEl = document.getElementById('heliosNotifAudio');
            if (audioEl) {
                audioEl.currentTime = 0;
                const promise = audioEl.play();
                if (promise !== undefined) {
                    promise.then(() => {
                        played = true;
                    }).catch(err => {
                        // Fall back to Web Audio API synth if browser blocks media element
                        this.playSynthChime();
                    });
                }
            }

            // 2. Fallback Web Audio API synthesizer
            if (!played) {
                this.playSynthChime();
            }
        },

        playSynthChime() {
            try {
                this.initAudioContext();
                if (!this.audioCtx) return;

                const ctx = this.audioCtx;
                if (ctx.state === 'suspended') {
                    ctx.resume();
                }

                const now = ctx.currentTime;

                // Tone 1: E5 (659.25 Hz)
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(659.25, now);
                gain1.gain.setValueAtTime(0.25, now);
                gain1.gain.exponentialRampToValueAtTime(0.0001, now + 0.9);
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.9);

                // Tone 2: B5 (987.77 Hz)
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(987.77, now + 0.12);
                gain2.gain.setValueAtTime(0.3, now + 0.12);
                gain2.gain.exponentialRampToValueAtTime(0.0001, now + 1.1);
                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.12);
                osc2.stop(now + 1.1);

                // Tone 3: E6 (1318.51 Hz)
                const osc3 = ctx.createOscillator();
                const gain3 = ctx.createGain();
                osc3.type = 'triangle';
                osc3.frequency.setValueAtTime(1318.51, now + 0.24);
                gain3.gain.setValueAtTime(0.25, now + 0.24);
                gain3.gain.exponentialRampToValueAtTime(0.0001, now + 1.4);
                osc3.connect(gain3);
                gain3.connect(ctx.destination);
                osc3.start(now + 0.24);
                osc3.stop(now + 1.4);
            } catch (e) {
                console.warn('Audio synth error:', e);
            }
        },

        toggleSound() {
            this.soundEnabled = !this.soundEnabled;
            localStorage.setItem('helios_admin_notif_sound', this.soundEnabled ? 'true' : 'false');
            if (this.soundEnabled) {
                this.playNotificationSound();
            }
        },

        testNotification() {
            const sample = {
                id: 'test_demo_' + Date.now(),
                title: 'Tes Notifikasi: Booking Masuk (Demo)',
                message: 'Ini adalah contoh bunyi lonceng concierge & pop-up notifikasi otomatis HELIOS.',
                badge: 'SIMULASI LIVE',
                badge_class: 'bg-[#D4AF37]/20 text-[#F5D77F] border-[#D4AF37]/40',
                icon: 'fa-solid fa-bell-concierge',
                icon_color: 'text-[#D4AF37]',
                action_url: '#',
                action_label: 'Lihat Demo',
                whatsapp_url: null,
                whatsapp_label: null,
                urgency: 'urgent',
                time_label: 'Baru saja'
            };
            this.triggerToast(sample, 1);
        }
    };
};

if (window.Alpine) {
    window.Alpine.data('adminNotificationManager', window.adminNotificationManager);
}
</script>

<div class="relative" 
     x-data="adminNotificationManager(
         {{ Js::from($allNotifs->values()) }}, 
         {{ $actionCount }}, 
         {{ $unreadCount }},
         {{ Js::from($readIds) }},
         {
             poll: '{{ route('admin.notifications.poll') }}',
             markRead: '{{ route('admin.notifications.mark-read') }}',
             markAllRead: '{{ route('admin.notifications.mark-all-read') }}'
         },
         '{{ csrf_token() }}'
     )" 
     @click.outside="notifOpen = false">

    <!-- Notification Bell Trigger Button -->
    <button @click="notifOpen = !notifOpen" 
            type="button" 
            class="relative p-2.5 rounded-xl bg-[#18181B] border border-zinc-800 text-zinc-300 hover:text-[#D4AF37] hover:border-[#D4AF37]/40 hover:bg-zinc-900 transition-all focus:outline-none"
            :class="{ 
                'border-[#D4AF37]/50 text-[#F5D77F] shadow-[0_0_15px_rgba(212,175,55,0.2)]': notifOpen,
                'animate-bounce': isBellShaking 
            }"
            title="Pusat Notifikasi Operasional">
        <i class="fa-solid fa-bell text-base" :class="{ 'text-[#F5D77F]': isBellShaking }"></i>
        
        <!-- Urgent / Action-Required Badge (Red) -->
        <template x-if="actionCount > 0">
            <span class="absolute -top-1 -right-1 flex h-5 min-w-5 px-1 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-[0_0_12px_rgba(244,63,94,0.7)] ring-2 ring-[#121214] animate-pulse"
                  x-text="actionCount > 99 ? '99+' : actionCount">
            </span>
        </template>
        
        <!-- General Unread Badge (Gold) -->
        <template x-if="actionCount === 0 && unreadCount > 0">
            <span class="absolute -top-1 -right-1 flex h-4 min-w-4 px-1 items-center justify-center rounded-full bg-[#D4AF37] text-[9px] font-bold text-black ring-2 ring-[#121214]"
                  x-text="unreadCount">
            </span>
        </template>
    </button>

    <!-- Dropdown Panel -->
    <div x-show="notifOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
         class="absolute right-0 mt-3 w-80 sm:w-[460px] rounded-2xl bg-[#121214] border border-[#D4AF37]/30 shadow-2xl shadow-black/90 z-50 overflow-hidden backdrop-blur-2xl">
         
        <!-- Header with Controls & Mark All Read -->
        <div class="px-5 py-4 border-b border-zinc-800 bg-[#0E0E10] flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#2D2307] border border-[#D4AF37]/40 flex items-center justify-center text-[#F5D77F] text-xs">
                    <i class="fa-solid fa-bell-concierge"></i>
                </div>
                <div>
                    <h4 class="font-['Cinzel',serif] text-xs sm:text-sm font-bold text-[#F5D77F] tracking-wide">Pusat Notifikasi</h4>
                    <p class="text-[10px] text-zinc-400">Monitoring real-time operasional HELIOS</p>
                </div>
            </div>

            <!-- Header Action Controls -->
            <div class="flex items-center gap-1.5 shrink-0">
                <!-- Mark All As Read Button -->
                <button type="button" 
                        @click="markAllAsRead()"
                        x-show="unreadCount > 0"
                        class="px-2.5 py-1.5 rounded-lg bg-zinc-900 hover:bg-emerald-500/15 border border-zinc-800 hover:border-emerald-500/40 text-zinc-400 hover:text-emerald-400 text-[10px] font-medium transition-all flex items-center gap-1.5"
                        title="Tandai semua notifikasi aktif sebagai sudah dibuka/dibaca">
                    <i class="fa-solid fa-check-double text-[9px] text-emerald-400"></i>
                    <span class="hidden sm:inline">Tandai Semua Dibaca</span>
                    <span class="sm:hidden">Semua</span>
                </button>

                <!-- Test Pop-up Trigger -->
                <button @click="testNotification()"
                        type="button"
                        class="p-1.5 px-2 rounded-lg bg-zinc-900 hover:bg-zinc-800 text-zinc-400 hover:text-[#F5D77F] border border-zinc-800 text-[10px] transition-colors flex items-center gap-1"
                        title="Klik untuk tes suara dan simulasi pop-up">
                    <i class="fa-solid fa-play text-[8px] text-[#D4AF37]"></i>
                    <span class="hidden sm:inline">Tes Pop-up</span>
                </button>

                <!-- Sound Mute/Unmute Toggle -->
                <button @click="toggleSound()" 
                        type="button" 
                        class="px-2 py-1.5 rounded-lg border text-[10px] font-semibold flex items-center gap-1.5 transition-all"
                        :class="soundEnabled ? 'bg-[#D4AF37]/15 border-[#D4AF37]/40 text-[#F5D77F]' : 'bg-zinc-900 border-zinc-800 text-zinc-500 hover:text-zinc-300'"
                        :title="soundEnabled ? 'Suara notifikasi aktif (Klik untuk membisukan)' : 'Suara notifikasi dibisukan (Klik untuk mengaktifkan)'">
                    <i class="fa-solid" :class="soundEnabled ? 'fa-volume-high text-[#D4AF37]' : 'fa-volume-xmark'"></i>
                </button>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="px-4 py-2 border-b border-zinc-800/80 bg-[#151518] flex items-center gap-1.5 overflow-x-auto text-[11px] font-medium custom-scrollbar">
            <!-- Active / Belum Dibaca Tab -->
            <button type="button" @click="filterTab = 'active'" 
                    class="px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap flex items-center gap-1.5"
                    :class="filterTab === 'active' ? 'bg-[#D4AF37]/20 text-[#F5D77F] font-bold border border-[#D4AF37]/40' : 'text-zinc-400 hover:text-white hover:bg-zinc-800'">
                <span>Belum Dibaca</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px]"
                      :class="unreadCount > 0 ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-800 text-zinc-400'"
                      x-text="unreadCount">
                </span>
            </button>

            <!-- Batas Waktu Tab -->
            <button type="button" @click="filterTab = 'time'" 
                    class="px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap flex items-center gap-1.5"
                    :class="filterTab === 'time' ? 'bg-amber-500/20 text-[#F5D77F] font-bold border border-amber-500/40' : 'text-zinc-400 hover:text-white hover:bg-zinc-800'">
                <i class="fa-solid fa-hourglass-half text-[10px]"></i>
                <span>Batas Waktu</span>
                <span class="text-[10px] opacity-70" x-text="'(' + activeNotifications.filter(n => n.category === 'time').length + ')'"></span>
            </button>

            <!-- Booking Baru Tab -->
            <button type="button" @click="filterTab = 'booking'" 
                    class="px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap flex items-center gap-1.5"
                    :class="filterTab === 'booking' ? 'bg-sky-500/20 text-sky-300 font-bold border border-sky-500/40' : 'text-zinc-400 hover:text-white hover:bg-zinc-800'">
                <i class="fa-solid fa-calendar-plus text-[10px]"></i>
                <span>Booking Baru</span>
                <span class="text-[10px] opacity-70" x-text="'(' + activeNotifications.filter(n => n.category === 'booking').length + ')'"></span>
            </button>

            <!-- Hari Ini Tab -->
            <button type="button" @click="filterTab = 'briefing'" 
                    class="px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap flex items-center gap-1.5"
                    :class="filterTab === 'briefing' ? 'bg-emerald-500/20 text-emerald-300 font-bold border border-emerald-500/40' : 'text-zinc-400 hover:text-white hover:bg-zinc-800'">
                <i class="fa-solid fa-sun text-[10px]"></i>
                <span>Hari Ini</span>
                <span class="text-[10px] opacity-70" x-text="'(' + activeNotifications.filter(n => n.category === 'briefing').length + ')'"></span>
            </button>

            <!-- Riwayat / Sudah Dibaca Tab -->
            <button type="button" @click="filterTab = 'history'" 
                    class="px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap flex items-center gap-1.5"
                    :class="filterTab === 'history' ? 'bg-zinc-800 text-zinc-200 font-bold border border-zinc-700' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-900'">
                <i class="fa-solid fa-clock-rotate-left text-[10px]"></i>
                <span>Sudah Dibaca</span>
                <span class="text-[10px] opacity-70" x-text="'(' + readNotifications.length + ')'"></span>
            </button>
        </div>

        <!-- Notification List -->
        <div class="max-h-[380px] sm:max-h-[440px] overflow-y-auto divide-y divide-zinc-800/60 custom-scrollbar">
            <template x-for="notif in filteredNotifications" :key="notif.id">
                <div class="p-4 transition-colors hover:bg-zinc-900/60 flex items-start gap-3.5 group relative"
                     :class="{ 'opacity-60 bg-zinc-950/40': isRead(notif.id) }">
                    
                    <!-- Icon Indicator -->
                    <div class="w-9 h-9 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center shrink-0 mt-0.5 group-hover:border-[#D4AF37]/40 transition-colors">
                        <i :class="notif.icon + ' ' + notif.icon_color + ' text-sm'"></i>
                    </div>

                    <!-- Content Details -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="inline-block px-2 py-0.5 rounded-md border text-[9px] font-bold tracking-wider uppercase"
                                  :class="notif.badge_class"
                                  x-text="notif.badge">
                            </span>
                            
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-zinc-500 shrink-0 font-mono" x-text="notif.time_label"></span>

                                <!-- Quick "Mark as Read" Button on Card -->
                                <template x-if="!isRead(notif.id)">
                                    <button @click.stop="markAsRead(notif.id)" 
                                            type="button" 
                                            class="px-2 py-0.5 rounded-md bg-zinc-800/80 hover:bg-emerald-500/20 text-zinc-400 hover:text-emerald-400 border border-zinc-700/60 hover:border-emerald-500/40 text-[9px] font-semibold transition-all flex items-center gap-1 shadow-sm"
                                            title="Tandai sudah dibuka/dibaca dan keluarkan dari daftar notifikasi aktif">
                                        <i class="fa-solid fa-check text-[9px]"></i>
                                        <span>Buka</span>
                                    </button>
                                </template>
                                <template x-if="isRead(notif.id)">
                                    <span class="text-[9px] text-emerald-500/80 font-semibold flex items-center gap-1">
                                        <i class="fa-solid fa-check-double text-[8px]"></i> Dibaca
                                    </span>
                                </template>
                            </div>
                        </div>

                        <h5 class="text-xs font-bold text-white mb-1 group-hover:text-[#F5D77F] transition-colors line-clamp-1"
                            x-text="notif.title">
                        </h5>

                        <p class="text-[11px] text-zinc-300 leading-relaxed mb-3" x-text="notif.message"></p>

                        <!-- Action Buttons: Clicking automatically marks as read -->
                        <div class="flex flex-wrap items-center gap-2">
                            <a :href="notif.action_url" 
                               @click="markAsRead(notif.id)"
                               class="px-3 py-1.5 rounded-lg bg-zinc-800 hover:bg-[#D4AF37] text-zinc-300 hover:text-black font-semibold text-[10px] uppercase tracking-wider transition-all border border-zinc-700 flex items-center gap-1.5">
                                <span x-text="notif.action_label"></span>
                                <i class="fa-solid fa-arrow-right text-[9px]"></i>
                            </a>

                            <template x-if="notif.whatsapp_url">
                                <a :href="notif.whatsapp_url" 
                                   @click="markAsRead(notif.id)"
                                   target="_blank" 
                                   class="px-3 py-1.5 rounded-lg bg-emerald-500/15 hover:bg-emerald-500 border border-emerald-500/40 text-emerald-400 hover:text-white font-semibold text-[10px] uppercase tracking-wider transition-all flex items-center gap-1.5"
                                   :title="notif.whatsapp_label">
                                    <i class="fa-brands fa-whatsapp text-xs"></i>
                                    <span x-text="notif.whatsapp_label"></span>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <template x-if="filteredNotifications.length === 0">
                <div class="py-12 px-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-zinc-900 border border-zinc-800 flex items-center justify-center mx-auto mb-3 text-zinc-500">
                        <i class="fa-solid fa-circle-check text-xl text-emerald-400"></i>
                    </div>
                    <template x-if="filterTab === 'history'">
                        <div>
                            <h5 class="text-xs font-bold text-white mb-1">Belum Ada Riwayat Dibaca</h5>
                            <p class="text-[11px] text-zinc-400 max-w-xs mx-auto">
                                Notifikasi yang telah Anda tandai selesai atau Anda buka akan tersimpan di sini.
                            </p>
                        </div>
                    </template>
                    <template x-if="filterTab !== 'history'">
                        <div>
                            <h5 class="text-xs font-bold text-white mb-1">Semua Notifikasi Telah Dibuka</h5>
                            <p class="text-[11px] text-zinc-400 max-w-xs mx-auto">
                                Tidak ada notifikasi aktif yang memerlukan tindakan. Seluruh agenda dan batas waktu telah terkendali.
                            </p>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <!-- Footer -->
        <div class="px-4 py-2.5 border-t border-zinc-800 bg-[#0E0E10] flex items-center justify-between text-[10px] text-zinc-500">
            <span class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Status Sistem: Sinkron Live (Maks 2x Peringatan)
            </span>
            <div class="flex items-center gap-3">
                <button @click="pollNotifications()" type="button" class="text-zinc-400 hover:text-[#D4AF37] transition-colors flex items-center gap-1">
                    <i class="fa-solid fa-rotate-right text-[9px]"></i>
                    Cek Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- POP-UP TOAST CONTAINER DI POJOK KANAN (TOP-RIGHT FLOATING STACK)   -->
    <!-- Pop-up and sound strictly limited to maximum 2 times per item     -->
    <!-- ================================================================= -->
    <div class="fixed top-24 right-6 z-50 flex flex-col gap-3.5 max-w-sm sm:max-w-md w-full pointer-events-none"
         role="region" 
         aria-live="polite" 
         aria-label="Pusat Notifikasi Pop-up Masuk">
        <template x-for="toast in toasts" :key="toast.toastId">
            <div x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-x-12 scale-95"
                 class="pointer-events-auto rounded-2xl bg-[#121214]/95 border border-[#D4AF37]/50 shadow-[0_12px_40px_rgba(0,0,0,0.85)] backdrop-blur-2xl p-4 sm:p-5 relative overflow-hidden group hover:border-[#D4AF37] transition-all">
                 
                 <!-- Glowing Top Accent Line -->
                 <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#D4AF37] via-[#F5D77F] to-[#D4AF37]"></div>

                 <!-- Top Bar of Toast: Ping Indicator, Badge, Time, and Close Button -->
                 <div class="flex items-center justify-between gap-2 mb-2">
                     <div class="flex items-center gap-2">
                         <span class="relative flex h-2 w-2">
                             <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                             <span class="relative inline-flex rounded-full h-2 w-2 bg-[#F5D77F]"></span>
                         </span>
                         <span class="px-2 py-0.5 rounded text-[9px] font-bold tracking-wider uppercase border"
                               :class="toast.badge_class"
                               x-text="toast.badge">
                         </span>
                     </div>

                     <div class="flex items-center gap-2">
                         <span class="text-[10px] text-zinc-400 font-mono" x-text="toast.time_label"></span>
                         <button @click="dismissToast(toast.toastId)" 
                                 type="button" 
                                 class="text-zinc-400 hover:text-white p-1 rounded-lg hover:bg-zinc-800 transition-colors"
                                 title="Tutup Notifikasi Pop-up">
                             <i class="fa-solid fa-xmark text-xs"></i>
                         </button>
                     </div>
                 </div>

                 <!-- Toast Body: Icon, Title, and Message -->
                 <div class="flex items-start gap-3 my-2">
                     <div class="w-9 h-9 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center shrink-0 text-sm"
                          :class="toast.icon_color">
                         <i :class="toast.icon"></i>
                     </div>
                     <div class="flex-1 min-w-0">
                         <h4 class="text-xs sm:text-sm font-bold text-white mb-1 group-hover:text-[#F5D77F] transition-colors leading-snug"
                             x-text="toast.title">
                         </h4>
                         <p class="text-[11px] text-zinc-300 leading-relaxed line-clamp-2"
                            x-text="toast.message">
                         </p>
                     </div>
                 </div>

                 <!-- Toast Actions: Direct Link, WhatsApp, and Quick Mark As Read -->
                 <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-zinc-800/80 mt-2">
                     <div class="flex items-center gap-2">
                         <a :href="toast.action_url" 
                            @click="markAsRead(toast.id)"
                            class="px-3 py-1.5 rounded-lg bg-[#D4AF37] hover:bg-[#F5D77F] text-black font-bold text-[10px] uppercase tracking-wider transition-all flex items-center gap-1.5 shadow-sm">
                             <span x-text="toast.action_label || 'Lihat Detail'"></span>
                             <i class="fa-solid fa-arrow-right text-[9px]"></i>
                         </a>

                         <template x-if="toast.whatsapp_url">
                             <a :href="toast.whatsapp_url" 
                                @click="markAsRead(toast.id)"
                                target="_blank"
                                class="px-2.5 py-1.5 rounded-lg bg-emerald-500/20 hover:bg-emerald-500 border border-emerald-500/40 text-emerald-300 hover:text-white font-semibold text-[10px] uppercase tracking-wider transition-all flex items-center gap-1">
                                 <i class="fa-brands fa-whatsapp text-xs"></i>
                                 <span class="hidden sm:inline" x-text="toast.whatsapp_label || 'WhatsApp'"></span>
                             </a>
                         </template>
                     </div>

                     <div class="flex items-center gap-2">
                         <button @click="markAsRead(toast.id); dismissToast(toast.toastId);"
                                 type="button"
                                 class="text-[10px] text-emerald-400 hover:text-emerald-300 font-medium flex items-center gap-1 transition-colors"
                                 title="Tandai sudah dibaca dan hapus dari daftar notifikasi">
                             <i class="fa-solid fa-check text-[9px]"></i>
                             <span>Tandai Dibaca</span>
                         </button>
                         <button @click="dismissToast(toast.toastId)"
                                 type="button"
                                 class="text-[10px] text-zinc-500 hover:text-zinc-300">
                             Abaikan
                         </button>
                     </div>
                 </div>
            </div>
        </template>
    </div>
</div>
