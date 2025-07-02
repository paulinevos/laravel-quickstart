<!DOCTYPE html>
<html>
<head>
    <title>Browse Users</title>
</head>
<body>
<h2>Users</h2>

@forelse ($users as $user)
    <p>
        @if ($user->userProfile !== null)
            {{ $user->name }}'s nickname is <i>{{ $user->userProfile->nickname }}.</i>
        @endif
        @if ($user->favoriteMovie !== null)
            Their favorite movie is <i>{{ $user->favoriteMovie['title'] }}</i>
        @endif
    </p>
@empty
    <p>No results</p>
@endforelse

</body>
</html>
