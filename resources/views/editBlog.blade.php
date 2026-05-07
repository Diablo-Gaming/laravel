<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Blog</title>
</head>
<body>

<h1>Edit Blog Post</h1>

<form
    action="{{ route('blogs.update', $blog->ID) }}"
    method="POST"
>

    @csrf
    @method('PUT')

    <label>Title:</label>

    <br>

    <input
        type="text"
        name="title"
        value="{{ $blog->title }}"
        required
    >

    <br><br>

    <label>Description:</label>

    <br>

    <textarea
        name="description"
        required
    >{{ $blog->description }}</textarea>

    <br><br>

    <input type="submit" value="Update">

</form>

<br>

<a href="{{ route('blogs.index') }}">
    Back to Blog List
</a>

</body>
</html>
