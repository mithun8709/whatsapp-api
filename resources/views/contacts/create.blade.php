<form method="POST" action="{{ route('contacts.store') }}">@csrf
    <input type="hidden" name="campaign_id" value="{{ $campaign_id }}">
    <input type="text" name="name" placeholder="Contact Name">
    <input type="text" name="phone" placeholder="Phone (+9199xxxxxx)">
    <button type="submit">Add Contact</button>
</form>
