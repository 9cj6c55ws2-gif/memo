<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メモ編集</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md p-6">
        <h1 class="text-xl font-bold mb-4">メモを編集</h1>
        <form action="/memos/{{ $memo->id }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="content" value="{{ $memo->content }}" class="w-full border rounded-lg px-4 py-2 mb-4">
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">更新する</button>
        </form>
    </div>
</body>
</html>