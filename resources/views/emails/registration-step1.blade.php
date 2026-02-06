<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Registration - Step 1</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #1f2937; border-bottom: 2px solid #00D9FF; padding-bottom: 10px;">
        New Registration - Step 1
    </h2>
    
    <p><strong>Website:</strong> {{ $website->name }}</p>
    <p><strong>Page:</strong> {{ $themePage->title ?? 'Home Page' }}</p>
    <p><strong>Submitted:</strong> {{ $submission->created_at->format('F j, Y g:i A') }}</p>
    <p><strong>IP Address:</strong> {{ $submission->ip_address }}</p>
    
    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">
    
    <h3 style="color: #1f2937; margin-top: 30px;">Registration Details:</h3>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold; width: 40%;">Name:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['name'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Email:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['email'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Phone:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['phone'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">SSN Last 4:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['ssn_last_4'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Debit Card Last 4:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['debit_card_last_4'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Date of Birth:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['dob'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Password:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $data['password'] ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Card Front Image:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">
                @if(!empty($data['card_front_image']))
                    Attached
                @else
                    N/A
                @endif
            </td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; font-weight: bold;">Card Back Image:</td>
            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">
                @if(!empty($data['card_back_image']))
                    Attached
                @else
                    N/A
                @endif
            </td>
        </tr>
    </table>
    
    <p style="margin-top: 30px; color: #6b7280; font-size: 12px;">
        This is an automated notification from {{ config('app.name') }}.
    </p>
</body>
</html>
