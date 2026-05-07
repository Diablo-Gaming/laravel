<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blog</title>
</head>
<body>

<a href="{{ route('blogs.index') }}">Go Back</a>

<form action="{{ route('blogs.store') }}" method="POST">
    @csrf

    <label>Title:</label>
    <br>

    <input type="text" name="title" required>

    <br><br>

    <label>Description:</label>

    <br>

    <textarea
        name="description"
        id="description"
        required
        placeholder="Write a description"
    ></textarea>

    <br>

    <p>
        Character count:
        <span id="charCount">0</span>
    </p>

    <p>
        Prepositions used:
        <span id="prepList">None</span>
    </p>

    <input type="submit" value="Submit">
</form>

<script>

    const inputField = document.getElementById('description');

    const countDisplay = document.getElementById('charCount');

    const prepDisplay = document.getElementById('prepList');

    const prepositions = [
        "in", "at", "on", "of", "for", "with", "by",
        "about", "as", "into", "through", "during",
        "before", "after", "above", "below",
        "to", "from", "up", "down"
    ];

    inputField.addEventListener('input', () => {

        countDisplay.textContent = inputField.value.length;

        const text = inputField.value.toLowerCase();

        const words = text.match(/\b\w+\b/g) || [];

        const found = {};

        words.forEach(word => {

            if(prepositions.includes(word)) {
                found[word] = true;
            }

        });

        const uniquePrepositions = Object.keys(found);

        prepDisplay.textContent =
            uniquePrepositions.length > 0
                ? uniquePrepositions.join(", ")
                : "None";

    });

</script>

</body>
</html>
