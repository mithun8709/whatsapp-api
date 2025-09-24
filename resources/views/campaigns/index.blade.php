<a href="{{ route('campaigns.create') }}">Create Campaign</a>
<table>
    <tr><th>Name</th><th>Sent</th><th>Action</th></tr>
    @foreach($campaigns as $c)
    <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->sent }}/{{ $c->total }}</td>
        <td>
            <a href="{{ route('campaigns.show',$c->id) }}">View</a>
            <form method="POST" action="{{ route('campaigns.sendAll',$c->id) }}">@csrf
                <button type="submit">Send All</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
