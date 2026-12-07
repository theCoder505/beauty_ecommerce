@extends('emails.layouts.master')

@section('preheader')
Response to your inquiry: {{ $contact->subject }}
@endsection

@section('content')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <!-- Title -->
    <tr>
        <td align="center" style="padding-bottom: 12px;">
            <h1 style="font-family: 'Playfair Display', Georgia, serif; font-size: 24px; line-height: 1.3; font-weight: 700; color: #1a1a1a; margin: 0;">
                Response to Your Inquiry
            </h1>
        </td>
    </tr>

    <!-- Decorative Accent Bar -->
    <tr>
        <td align="center" style="padding-bottom: 24px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td style="width: 30px; height: 1px; background-color: #ff1475;"></td>
                    <td style="padding: 0 10px; font-size: 13px; color: #e1276f;">✦</td>
                    <td style="width: 30px; height: 1px; background-color: #ff1475;"></td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Greeting -->
    <tr>
        <td style="font-size: 15px; line-height: 1.7; color: #6b7280; padding-bottom: 16px;">
            <p style="margin: 0 0 14px 0; font-weight: 600; color: #1a1a1a;">
                Hello {{ $contact->name }},
            </p>
            <p style="margin: 0; color: #6b7280;">
                Thank you for contacting {{ $siteName }}. Our team has reviewed your message regarding <strong>"{{ $contact->subject }}"</strong>.
            </p>
        </td>
    </tr>

    <!-- Admin Reply Box -->
    <tr>
        <td style="padding-bottom: 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background: #fff8fa; border-left: 4px solid #e1276f; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(225, 39, 111, 0.08);">
                <tr>
                    <td>
                        <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #e1276f; margin-bottom: 8px;">
                            ✦ Support Team Reply
                        </div>
                        <div style="font-size: 14px; line-height: 1.7; color: #1a1a1a; white-space: pre-line;">
{{ $reply }}
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Original Message Quote -->
    <tr>
        <td style="padding-bottom: 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background: #f9fafb; border: 1px solid #ffe4ec; border-radius: 8px; padding: 16px;">
                <tr>
                    <td>
                        <div style="font-size: 12px; font-weight: 600; color: #9ca3af; margin-bottom: 6px;">
                            Your Original Message (Sent on {{ $contact->created_at->format('M d, Y h:i A') }}):
                        </div>
                        <div style="font-size: 13px; line-height: 1.6; color: #6b7280; font-style: italic;">
                            "{{ $contact->message }}"
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Footer Note -->
    <tr>
        <td style="font-size: 13px; line-height: 1.6; color: #9ca3af; text-align: center; border-top: 1px solid #ffe4ec; padding-top: 16px;">
            If you have any further questions, feel free to reply directly or visit our contact page.
        </td>
    </tr>
</table>
@endsection