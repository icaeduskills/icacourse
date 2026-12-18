<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBA Online Loan Application</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                border-radius: 0px !important;
            }

            .content {
                padding: 20px 15px !important;
            }
        }
    </style>
</head>

<body
    style="margin: 0; padding: 0; font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f4f6fc; color: #1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f6fc; padding: 30px 0;">
        <tr>
            <td align="center">
                <table class="container" width="600" cellpadding="0" cellspacing="0" border="0"
                    style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.05);">

                    <!-- Top Bar Logo -->
                    <tr>
                        <td
                            style="padding: 24px 30px 16px 30px; text-align: left; background-color: #ffffff; border-bottom: 1px solid #f1f5f9;">
                            <img src="https://www.icacourse.in/assets/frontend/images/logo.png" alt="ICA Logo"
                                style="max-height: 45px; display: block; border: 0;">
                        </td>
                    </tr>
                    <!-- Banner / Header -->
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 40px 30px; text-align: center;">
                            <div
                                style="display: inline-block; background-color: rgba(255, 255, 255, 0.15); padding: 12px; border-radius: 50%; margin-bottom: 16px;">
                                <!-- Icon Placeholder: Checkmark / Document -->
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ffffff"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    style="display: block;">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </div>
                            <h1
                                style="margin: 0 0 8px 0; font-size: 24px; font-weight: 700; color: #ffffff; letter-spacing: -0.5px;">
                                Loan Application Received</h1>
                            <p style="margin: 0; font-size: 14px; color: #bfdbfe; font-weight: 400; line-height: 1.4;">
                                BBA Online Loan Application Details</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="content" style="padding: 35px 30px;">
                            <p style="margin: 0 0 24px 0; font-size: 15px; line-height: 1.6; color: #334155;">
                                Hello Counselor,
                            </p>
                            <p style="margin: 0 0 30px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                {{ $data['full_name'] }} - loan application has been successfully submitted and is under
                                review. Below are the details of loan application:
                            </p>
                            <h3
                                style="margin: 0 0 12px 0; font-size: 14px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                                Application & Payment Info</h3>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 25px;">
                                @if(!empty($data['student_code']))
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td
                                            style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                            Student Code</td>
                                        <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;"><span
                                                style="background-color: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 4px; font-weight: 700; font-family: monospace;">{{ $data['student_code'] }}</span>
                                        </td>
                                    </tr>
                                @endif
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Order ID</td>
                                    <td
                                        style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%; font-family: monospace;">
                                        {{ $data['order_id'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Payment ID</td>
                                    <td
                                        style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%; font-family: monospace;">
                                        {{ $data['payment_id'] ?? 'N/A' }}
                                    </td>
                                </tr>
                                @if(!empty($data['money_receipt']))
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td
                                            style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                            Money Receipt</td>
                                        <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                            {{ $data['money_receipt'] }}
                                        </td>
                                    </tr>
                                @endif
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Booking Amount</td>
                                    <td
                                        style="padding: 10px 0; font-size: 14px; color: #059669; width: 60%; font-weight: 700;">
                                        ₹{{ number_format($data['amount']) }}/-</td>
                                </tr>
                            </table>
                            <!-- Section: Personal Details -->
                            <h3
                                style="margin: 25px 0 12px 0; font-size: 14px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                                Personal Information</h3>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 25px;">
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Full Name</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ $data['full_name'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Email Address</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;"><a
                                            href="mailto:{{ $data['email'] }}"
                                            style="color: #2563eb; text-decoration: none;">{{ $data['email'] }}</a></td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Mobile Number</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ $data['mobile'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Date of Birth</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ date('d M, Y', strtotime($data['date_of_birth'])) }}
                                    </td>
                                </tr>
                            </table>
                            <!-- Section: Identification & Document Verification -->
                            <h3
                                style="margin: 25px 0 12px 0; font-size: 14px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                                Identification & Address</h3>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 10px;">
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Aadhaar Number</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ $data['adhar_number'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        PAN Number</td>
                                    <td
                                        style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%; text-transform: uppercase;">
                                        {{ $data['pan_number'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        City / State</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ $data['city'] }}, {{ $data['state'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Address</td>
                                    <td
                                        style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%; line-height: 1.4;">
                                        {{ $data['address'] }}
                                    </td>
                                </tr>
                            </table>
                            <h3
                                style="margin: 25px 0 12px 0; font-size: 14px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                                Guardian Details </h3>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 10px;">
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Guardian Name</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ $data['guardian_name'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Guardian Mobile</td>
                                    <td
                                        style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%; text-transform: uppercase;">
                                        {{ $data['guardian_mobile'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Guardian Aadhar Number</td>
                                    <td style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%;">
                                        {{ $data['guardian_adhar_number'] }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td
                                        style="padding: 10px 0; font-size: 13px; font-weight: 600; color: #64748b; width: 40%;">
                                        Guardian PAN Number</td>
                                    <td
                                        style="padding: 10px 0; font-size: 13px; color: #0f172a; width: 60%; line-height: 1.4;">
                                        {{ $data['guardian_pan_number'] }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td class="footer"
                            style="background-color: #f8fafc; padding: 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.6;">
                            <div style="margin-top: 15px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
                                <strong>ICA Edu Skills Pvt Ltd</strong><br>
                                Unit 1401, Eco Centre, Plot-O4, Block-EM, Sector V, Salt Lake, Kolkata-700091
                            </div>
                            <p style="margin: 15px 0 0 0; font-size: 11px; color: #94a3b8;">&copy; {{ date('Y') }} ICA
                                Edu Skills Pvt Ltd. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>