<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blog List</title>
</head>
<body>

<h1>Blog Posts</h1>

<a href="{{ route('blogs.create') }}">
    Add New Post
</a>

<br><br>

<table border="1" cellpadding="10">

    <thead>
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    </thead>

    <tbody>

    @forelse($blogs as $blog)

        <tr>

            <td>{{ $blog->title }}</td>

            <td>{{ $blog->description }}</td>

            <td>

                <a href="{{ route('blogs.edit', $blog->ID) }}">
                    Edit
                </a>

                |

                <form
                    action="{{ route('blogs.delete', $blog->ID) }}"
                    method="POST"
                    style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete?')"
                >

                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="3">
                No posts available
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

</body>
</html>
