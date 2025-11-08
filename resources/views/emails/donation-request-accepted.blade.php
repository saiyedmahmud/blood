<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Request Accepted</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f3f4f6;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #34C759 0%, #30D158 100%); padding: 40px 30px; text-align: center;">
                            <div style="width: 80px; height: 80px; background-color: rgba(255, 255, 255, 0.2); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                                <div style="font-size: 48px;">✅</div>
                            </div>
                            <h1 style="margin: 0; color: #ffffff; font-size: 32px; font-weight: 900; letter-spacing: -0.03em;">
                                Request Accepted!
                            </h1>
                            <p style="margin: 10px 0 0 0; color: rgba(255, 255, 255, 0.9); font-size: 18px; font-weight: 600;">
                                Great news! A donor is ready to help.
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="margin: 0 0 20px 0; font-size: 18px; color: #1C1C1E; line-height: 1.6; font-weight: 600;">
                                Hello <strong style="color: #34C759;">{{ $donationRequest->requester->name }}</strong>,
                            </p>
                            
                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #1C1C1E; line-height: 1.7; font-weight: 500;">
                                Wonderful news! <strong>{{ $donationRequest->donor->name }}</strong> has accepted your blood donation request for <strong>{{ $donationRequest->patient_name }}</strong>. Please contact them as soon as possible to coordinate the donation.
                            </p>
                            
                            <!-- Success Banner -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, rgba(52, 199, 89, 0.1), rgba(48, 209, 88, 0.08)); border: 2px solid rgba(52, 199, 89, 0.3); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <h2 style="margin: 0 0 15px 0; font-size: 20px; color: #34C759; font-weight: 900; letter-spacing: -0.02em;">
                                            🎉 Donor Information
                                        </h2>
                                        
                                        <table width="100%" cellpadding="8" cellspacing="0">
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 14px; width: 150px; text-transform: uppercase;">Donor Name:</td>
                                                <td style="color: #1C1C1E; font-size: 16px; font-weight: 700;">{{ $donationRequest->donor->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 14px; text-transform: uppercase;">Phone Number:</td>
                                                <td style="color: #1C1C1E; font-size: 16px; font-weight: 700;">
                                                    <a href="tel:{{ $donationRequest->donor->phone }}" style="color: #007AFF; text-decoration: none; font-weight: 900;">
                                                        {{ $donationRequest->donor->phone }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 14px; text-transform: uppercase;">Blood Group:</td>
                                                <td style="color: #1C1C1E; font-size: 16px;">
                                                    <span style="display: inline-block; background: linear-gradient(135deg, #FF3B30, #FF6B6B); color: #ffffff; padding: 6px 14px; border-radius: 8px; font-weight: 900; box-shadow: 0 4px 12px rgba(255, 59, 48, 0.3);">
                                                        {{ $donationRequest->donor->blood_group }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 14px; text-transform: uppercase;">City:</td>
                                                <td style="color: #1C1C1E; font-size: 16px; font-weight: 600;">{{ $donationRequest->donor->city }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Request Details Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #F2F2F7; border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #1C1C1E; font-weight: 900; letter-spacing: -0.02em;">
                                            📋 Your Request Details
                                        </h2>
                                        
                                        <table width="100%" cellpadding="8" cellspacing="0">
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 13px; width: 150px; text-transform: uppercase;">Patient Name:</td>
                                                <td style="color: #1C1C1E; font-size: 15px; font-weight: 600;">{{ $donationRequest->patient_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 13px; text-transform: uppercase;">Hospital:</td>
                                                <td style="color: #1C1C1E; font-size: 15px; font-weight: 600;">{{ $donationRequest->hospital_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 13px; text-transform: uppercase;">Location:</td>
                                                <td style="color: #1C1C1E; font-size: 15px; font-weight: 600;">{{ $donationRequest->location }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 13px; text-transform: uppercase;">Date Needed:</td>
                                                <td style="color: #1C1C1E; font-size: 15px; font-weight: 600;">{{ $donationRequest->needed_date->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: 700; color: #8E8E93; font-size: 13px; text-transform: uppercase;">Time Needed:</td>
                                                <td style="color: #1C1C1E; font-size: 15px; font-weight: 600;">{{ date('g:i A', strtotime($donationRequest->needed_time)) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Action Items -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, rgba(0, 122, 255, 0.1), rgba(52, 120, 246, 0.08)); border: 2px solid rgba(0, 122, 255, 0.2); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <h3 style="margin: 0 0 12px 0; font-size: 16px; color: #007AFF; font-weight: 900;">
                                            📞 Next Steps
                                        </h3>
                                        <ol style="margin: 0; padding-left: 20px; color: #007AFF; font-weight: 600; line-height: 1.8;">
                                            <li style="margin-bottom: 8px;">Call the donor at <strong>{{ $donationRequest->donor->phone }}</strong></li>
                                            <li style="margin-bottom: 8px;">Confirm the donation date and time</li>
                                            <li style="margin-bottom: 8px;">Share the hospital location details</li>
                                            <li>Coordinate pickup or meeting arrangements</li>
                                        </ol>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Call to Action -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="tel:{{ $donationRequest->donor->phone }}" style="display: inline-block; background: linear-gradient(135deg, #34C759, #30D158); color: #ffffff; padding: 16px 40px; border-radius: 12px; text-decoration: none; font-weight: 900; font-size: 16px; box-shadow: 0 4px 15px rgba(52, 199, 89, 0.3); letter-spacing: -0.01em;">
                                            📱 Call Donor Now
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin: 0 0 20px 0; font-size: 15px; color: #8E8E93; line-height: 1.7; font-weight: 500;">
                                Thank you for using BloodFinder. Your quick action can save a life. Please keep us updated on the donation outcome.
                            </p>
                            
                            <p style="margin: 0; font-size: 15px; color: #8E8E93; line-height: 1.7; font-weight: 500;">
                                Best regards,<br>
                                <strong style="color: #FF3B30; font-weight: 900;">The BloodFinder Team</strong>
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F2F2F7; padding: 25px 30px; text-align: center; border-top: 1px solid rgba(0, 0, 0, 0.08);">
                            <p style="margin: 0 0 10px 0; font-size: 13px; color: #8E8E93; font-weight: 600;">
                                🩸 Every drop counts. Every donor matters.
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #8E8E93; font-weight: 500;">
                                © {{ date('Y') }} BloodFinder. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
