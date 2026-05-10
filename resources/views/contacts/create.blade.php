<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Contact</title>
</head>
<body>
    <h1>Create New Contact</h1>
    <form action="{{ route('contacts.create') }}" method="POST">
        @csrf
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Name" required><br><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="exemple@.com" required><br><br>
        
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" placeholder="XXX-XXX-XXX" required><br><br>
        
        <button type="submit">Create Contact</button>
        <a href={{ route('contacts.index') }}>Back to Contacts List</a>
    </form>
    
</body>
</html>