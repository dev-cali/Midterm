<!DOCTYPE html>
<html>
<head>
    <title>Laravel Features</title>
</head>

<style>
    body {
        font-family: "Times New Roman", Times, serif;
    }
    p {
        font-family: "Times New Roman", Times, serif;
    }
</style>

<body>

<h1>Laravel Features</h1>

<table border="1" cellpadding="8" style="border-collapse: collapse;">
    <tr>
        <th>ID</th>
        <th>Feature Name</th>
        <th>Description</th>
    </tr>

    @foreach($features as $feature)
    <tr>
        <td>{{ $feature->id }}</td>
        <td>{{ $feature->name }}</td>
        <td>{{ $feature->description }}</td>
    </tr>
    @endforeach

</table>

<p>©2025 Web Development Technologies - Midterm Exam</p>

</body>
</html>