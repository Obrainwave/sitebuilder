<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Form Submission</title>
</head>
<body>
    <h2>New Form Submission</h2>
    
    <p><strong>Form:</strong> {{ $form->name }}</p>
    <p><strong>Website:</strong> {{ $website->name }}</p>
    <p><strong>Submitted:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
    
    <hr>
    
    <h3>Submission Details:</h3>
    <table style="border-collapse: collapse; width: 100%;">
        @foreach($form->fields as $field)
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 8px; font-weight: bold; width: 30%;">{{ $field['label'] }}:</td>
                <td style="padding: 8px;">
                    @if(isset($submission[$field['name']]))
                        @if(is_array($submission[$field['name']]))
                            {{ implode(', ', $submission[$field['name']]) }}
                        @else
                            {{ $submission[$field['name']] }}
                        @endif
                    @else
                        <em>Not provided</em>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
