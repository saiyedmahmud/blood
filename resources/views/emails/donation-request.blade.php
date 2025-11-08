<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Request</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f3f4f6;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: bold;">
                                🩸 Blood Donation Request
                            </h1>
                            <p style="margin: 10px 0 0 0; color: #fca5a5; font-size: 16px;">
                                Someone needs your help!
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #374151; line-height: 1.6;">
                                Hello <strong>{{ $donationRequest->donor->name }}</strong>,
                            </p>
                            
                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #374151; line-height: 1.6;">
                                You have received a new blood donation request from <strong>{{ $donationRequest->requester->name }}</strong>. Your help could save a life!
                            </p>
                            
                            <!-- Request Details Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px; padding: 20px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #dc2626;">
                                            Request Details
                                        </h2>
                                        
                                        <table width="100%" cellpadding="8" cellspacing="0">
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px; width: 150px;">Patient Name:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ $donationRequest->patient_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px;">Blood Group:</td>
                                                <td style="color: #111827; font-size: 14px;">
                                                    <span style="display: inline-block; background-color: #dc2626; color: #ffffff; padding: 4px 12px; border-radius: 6px; font-weight: bold;">
                                                        {{ $donationRequest->blood_group }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px;">Hospital:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ $donationRequest->hospital_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px;">Location:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ $donationRequest->location }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px;">Date Needed:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ $donationRequest->needed_date->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px;">Time Needed:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ date('g:i A', strtotime($donationRequest->needed_time)) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px;">Condition:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ $donationRequest->patient_condition }}</td>
                                            </tr>
                                            @if($donationRequest->additional_notes)
                                            <tr>
                                                <td style="font-weight: bold; color: #6b7280; font-size: 14px; vertical-align: top;">Additional Notes:</td>
                                                <td style="color: #111827; font-size: 14px;">{{ $donationRequest->additional_notes }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Requester Contact -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 20px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <h3 style="margin: 0 0 10px 0; font-size: 16px; color: #1e40af;">
                                            Requester Contact Information
                                        </h3>
                                        <p style="margin: 0; color: #374151; font-size: 14px;">
                                            <strong>Name:</strong> {{ $donationRequest->requester->name }}<br>
                                            <strong>Phone:</strong> {{ $donationRequest->requester->phone }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('donation-requests.index') }}" style="display: inline-block; background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: #ffffff; text-decoration: none; padding: 16px 40px; border-radius: 8px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 6px rgba(220, 38, 38, 0.3);">
                                            View Request & Respond
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin: 20px 0 0 0; font-size: 14px; color: #6b7280; text-align: center; line-height: 1.6;">
                                You can accept or reject this request from your dashboard
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #6b7280;">
                                Thank you for being a lifesaver! 💝
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #9ca3af;">
                                © {{ date('Y') }} BloodFinder. All rights reserved.<br>
                                This email was sent because you registered as a blood donor.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
