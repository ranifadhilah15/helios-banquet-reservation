<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Reservasi HELIOS</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0B0B0C; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #F4F4F5;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #0B0B0C; padding: 40px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="background-color: #121214; border: 1px solid rgba(212, 175, 55, 0.3); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding: 35px 20px 25px; background: linear-gradient(180deg, #1A1A1E 0%, #121214 100%); border-bottom: 1px solid rgba(212, 175, 55, 0.2);">
                            <h1 style="margin: 0; font-size: 28px; letter-spacing: 0.25em; color: #D4AF37; text-transform: uppercase; font-weight: 700;">H E L I O S</h1>
                            <p style="margin: 5px 0 0; font-size: 11px; letter-spacing: 0.35em; color: #A1A1AA; text-transform: uppercase;">LUCK &amp; LIBARE</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 35px 30px;">
                            <h2 style="margin: 0 0 12px; font-size: 20px; color: #F5D77F; font-weight: 600;">Terima Kasih, {{ $reservation->customer->name }}</h2>
                            <p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6; color: #D4D4D8;">
                                Inisiasi reservasi Banquet Hall Anda telah berhasil tercatat di sistem kami. Tim Sales &amp; Event Planner HELIOS akan segera menindaklanjuti permohonan Anda.
                            </p>

                            <!-- Reservation Details Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #18181B; border: 1px solid rgba(212, 175, 55, 0.2); border-radius: 12px; margin-bottom: 25px; padding: 20px;">
                                <tr>
                                    <td style="padding: 6px 0; font-size: 13px; color: #A1A1AA; width: 40%;">Kode Reservasi</td>
                                    <td style="padding: 6px 0; font-size: 14px; color: #F5D77F; font-weight: 700;">#{{ $reservation->reservation_code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 13px; color: #A1A1AA;">Tipe Inisiasi</td>
                                    <td style="padding: 6px 0; font-size: 14px; color: #F4F4F5; font-weight: 600;">
                                        {{ $reservation->reservation_type === 'LOCK_DATE' ? 'Lock Tanggal (Hold 24 Jam)' : 'Tanya & Konsultasi' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 13px; color: #A1A1AA;">Tanggal Acara</td>
                                    <td style="padding: 6px 0; font-size: 14px; color: #F4F4F5;">{{ \Carbon\Carbon::parse($reservation->event_date)->translatedFormat('l, d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 13px; color: #A1A1AA;">Sesi Waktu</td>
                                    <td style="padding: 6px 0; font-size: 14px; color: #F4F4F5;">{{ $reservation->session_label }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 13px; color: #A1A1AA;">Estimasi Tamu</td>
                                    <td style="padding: 6px 0; font-size: 14px; color: #F4F4F5;">{{ number_format($reservation->estimated_pax, 0, ',', '.') }} Pax</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 13px; color: #A1A1AA;">Pilihan Paket</td>
                                    <td style="padding: 6px 0; font-size: 14px; color: #D4AF37; font-weight: 600;">{{ $reservation->package?->name ?? 'Custom Package' }}</td>
                                </tr>
                                @if($reservation->total_amount)
                                <tr>
                                    <td style="padding: 8px 0 0; font-size: 13px; color: #A1A1AA; border-top: 1px dashed rgba(212, 175, 55, 0.2);">Perkiraan Total Investasi</td>
                                    <td style="padding: 8px 0 0; font-size: 16px; color: #F5D77F; font-weight: 700; border-top: 1px dashed rgba(212, 175, 55, 0.2);">
                                        Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endif
                            </table>

                            @if($reservation->special_requests)
                            <div style="background-color: rgba(26, 26, 30, 0.6); border-left: 3px solid #D4AF37; padding: 12px 16px; border-radius: 4px; margin-bottom: 25px;">
                                <p style="margin: 0 0 4px; font-size: 12px; color: #A1A1AA; text-transform: uppercase;">Catatan Kebutuhan Khusus:</p>
                                <p style="margin: 0; font-size: 13px; color: #E4E4E7; font-style: italic;">"{{ $reservation->special_requests }}"</p>
                            </div>
                            @endif

                            <p style="margin: 0 0 25px; font-size: 14px; line-height: 1.6; color: #A1A1AA;">
                                Untuk verifikasi jadwal dan instruksi pembayaran Uang Muka (Down Payment), silakan langsung berkomunikasi dengan Sales Banquet Officer kami via WhatsApp dengan menekan tombol di bawah ini:
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center">
                                        <a href="https://wa.me/{{ config('services.whatsapp.admin_number', '6282299182200') }}?text={{ urlencode('Halo Admin HELIOS, saya ingin konfirmasi reservasi #' . $reservation->reservation_code) }}" 
                                           style="display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #F5D77F 0%, #D4AF37 50%, #997A2E 100%); color: #0B0B0C; text-decoration: none; font-weight: 700; font-size: 14px; border-radius: 30px; letter-spacing: 0.05em; text-transform: uppercase; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                                            Hubungi Sales Admin HELIOS
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding: 25px 20px; background-color: #0B0B0C; border-top: 1px solid rgba(212, 175, 55, 0.15); font-size: 12px; color: #71717A;">
                            <p style="margin: 0 0 6px;">HELIOS Restaurant &amp; Grand Banquet Hall</p>
                            <p style="margin: 0;">Ruko Golf Island, Pantai Indah Kapuk St No.250 Blok E, Penjaringan, Jakarta 14470 • Telepon: (021) 555-8888</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
