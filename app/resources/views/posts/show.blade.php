<!DOCTYPE HTML>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>
            Laravel Blog Article #{{ $post->id }}
        </title>
        <style>
            table {
                border-collapse: collapse;
            }
            table td, table th {
                padding: 5px 10px;
                border: 1px solid #e5e5e5;
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Property Name</th>
                    <th>Property Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ID</td>
                    <td>{{ $post->id }}</td>
                </tr>
                <tr>
                    <td>Title</td>
                    <td>{{ $post->title }}</td>
                </tr>
                <tr>
                    <td>Slug</td>
                    <td>{{ $post->slug }}</td>
                </tr>
                <tr>
                    <td>Text</td>
                    <td>{{ $post->content }}</td>
                </tr>
                <tr>
                    <td>Author</td>
                    <td>{{ $post->author?->name ?? 'No author' }}</td>
                </tr>
            </tbody>
        </table>
    </body>
</html>