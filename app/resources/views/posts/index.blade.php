<!DOCTYPE HTML>
<html>
    <head>
        <title>
            Laravel Blog
        </title>
        <style>
            table td {
                padding: 5px 10px;
                border: 1px solid #e5e5e5;
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>title</th>
                    <th>slug</th>
                    <th>text</th>
                    <th>author</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
                        <td>{{ $post->slug }}</td>
                        <td>{{ $post->content }}</td>
                        <td>{{ $post->author?->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>