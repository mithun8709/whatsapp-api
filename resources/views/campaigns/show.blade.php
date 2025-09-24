<h2>{{ $campaign->name }}</h2>
<a href="{{ route('contacts.create',$campaign->id) }}">Add Contact</a>
<table>
    <tr><th>Name</th><th>Phone</th><th>Status</th></tr>
    @foreach($campaign->contacts as $contact)
    <tr>
        <td>{{ $contact->name }}</td>
        <td>{{ $contact->phone }}</td>
        <td>{{ $contact->status }}</td>
    </tr>
    @endforeach
</table>
<form method="POST" action="{{ route('campaigns.sendAll',$campaign->id) }}">@csrf
    <button type="submit">Send All Messages</button>
</form>
