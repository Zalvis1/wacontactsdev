<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Welcome to WAContacts!</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f2f2; font-family:Arial, sans-serif;">

    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color:#f2f2f2; padding:20px 0;">
        <tr>
            <td align="center">

                <!-- Container -->
                <table width="600" border="0" cellspacing="0" cellpadding="0" 
                       style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

                    <!-- Header -->
                    <tr>
                        <td style="background-color:#25D366; padding:20px; text-align:center; color:#ffffff; font-size:24px; font-weight:bold;">
                            Welcome to WAContacts!
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:20px; color:#333333; font-size:15px; line-height:1.6;">
                            <p style="margin:0 0 15px 0;">
                                Hello <strong>{{ $username }}</strong>,
                            </p>

                            <p style="margin:0 0 15px 0;">
                                Thank you for registering with WAContacts. We’re excited to have you on board!
                            </p>

                            <p style="margin:0 0 15px 0;">
                                WAContacts helps you grow your business by increasing your WhatsApp visibility, contacts, and customer reach. 
                                To get started, watch our quick setup guide:
                            </p>

                            <p style="margin:0 0 20px 0;">
                                <a href="https://youtu.be/u4DGyaSdz74?si=pCUOgAUgqno9FEM4" 
                                   style="color:#25D366; font-weight:bold; text-decoration:none;">
                                   Watch Getting Started Guide →
                                </a>
                            </p>

                            <p style="margin:0 0 20px 0;">
                                If you have any questions, our support team is always here to help.
                            </p>

                            <p style="margin:0;">
                                Best Regards,<br>
                                <strong>WAContacts</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:15px; font-size:12px; color:#666666; text-align:center; background-color:#fafafa;">
                            © {{ date('Y') }} WAContacts. All rights reserved.
                        </td>
                    </tr>

                </table>
                <!-- End Container -->

            </td>
        </tr>
    </table>

</body>
</html>
