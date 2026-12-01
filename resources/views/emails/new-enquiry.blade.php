@php
    $rows = array_filter([
        'Name' => $enquiry->fullName(),
        'Email' => $enquiry->email,
        'Phone' => $enquiry->phone,
        'Form' => $enquiry->form_name,
        'Package' => $enquiry->package_name,
        'Preferred travel date' => $enquiry->travel_date?->format('j F Y'),
        'Time of year' => $enquiry->time_of_year,
        'People in group' => $enquiry->group_size,
        'Nights' => $enquiry->nights,
        'Second quote from a partner' => $enquiry->second_quote,
        'Special request' => $enquiry->special_request,
    ]);
    foreach ($enquiry->quiz_answers ?? [] as $answer) {
        $rows[$answer['question']] = $answer['answer'];
    }
    $rows['Source'] = $enquiry->source;
@endphp
<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #021a29;">
    <h1 style="font-size: 20px;">New enquiry</h1>
    <table cellpadding="6" style="border-collapse: collapse;">
        @foreach ($rows as $label => $value)
            <tr>
                <th align="left" valign="top" style="border-bottom: 1px solid #e1e6eb;">{{ $label }}</th>
                <td style="border-bottom: 1px solid #e1e6eb; white-space: pre-line;">{{ $value }}</td>
            </tr>
        @endforeach
    </table>
    <p><a href="{{ url('/admin/enquiries/'.$enquiry->id) }}">Open in the admin</a></p>
</body>
</html>
