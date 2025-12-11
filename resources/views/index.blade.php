<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bio Links</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 50px;
            background: #f3f4f6;
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        .link-btn {
            display: block;
            background: #4f46e5;
            color: white;
            padding: 15px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s;
        }

        .link-btn:hover {
            background: #4338ca;
            transform: scale(1.02);
        }

        .empty-msg {
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <img src="https://ui-avatars.com/api/?name=William+Dias&background=random" style="border-radius: 50%; width: 100px;">
        <h1>William Dias</h1>
        <p>Backend Developer PHP 🐘</p>

        <div class="links-list">
            @foreach ($links as $link)
            <a href="{{ $link->url }}" target="_blank" class="link-btn">
                {{ $link->title }}
            </a>
            @endforeach

            @if($links->isEmpty())
            <p class="empty-msg">No links created yet.</p>
            @endif
        </div>
    </div>
</body>

</html>
