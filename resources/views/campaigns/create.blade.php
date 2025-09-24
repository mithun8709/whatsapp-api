<form method="POST" action="{{ route('campaigns.store') }}">@csrf
    <input type="text" name="name" placeholder="Campaign Name" required>
    <textarea name="message_template" placeholder="Message Template"></textarea>
    <button type="submit">Create</button>
</form>
