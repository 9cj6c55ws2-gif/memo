<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Memo App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">メモ帳</h1>

        <!-- メモ保存フォーム -->
       <form action="/memos" method="POST" class="flex flex-col gap-3 mb-6">
    @csrf
    
    <!-- ▼ このセレクトボックスを追加 ▼ -->
    <select name="category_id" class="border rounded-lg p-2">
        <option value="">カテゴリーを選択（任意）</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
    <!-- ▲ここまで▲ -->

    <textarea name="content" class="border rounded-lg p-3" placeholder="メモを入力..."></textarea>
    <button type="submit" class="bg-blue-500 text-white p-2 rounded-lg">追加する</button>
</form>

        <!-- メモ一覧 ＆ 削除ボタン -->
        <ul class="space-y-3">
            @foreach ($memos as $memo)
            <li class="bg-gray-50 p-3 rounded-lg border flex justify-between items-center">
    <span class="text-gray-700">{{ $memo->content }}</span>
    
    <!-- ここに gap-3 を入れて隙間を空けました -->
    <div class="flex items-center gap-3">
        <!-- ▼ カテゴリー名ラベル ▼ -->
                @if($memo->category)
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                        {{ $memo->category->name }}
                    </span>
                @endif
                <!-- ▲ここまで▲ -->
        <!-- 編集ボタン -->
        <a href="/memos/{{ $memo->id }}/edit" class="text-blue-500 hover:text-blue-700 text-sm font-bold">編集</a>
        
        <!-- 削除ボタン -->
        <form action="/memos/{{ $memo->id }}" method="POST" onsubmit="return confirm('本当に削除しますか？');" class="mb-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-bold">削除</button>
        </form>
    </div>
</li>
            @endforeach
        </ul>
    </div>
    <div class="mb-4">
    <a href="{{ route('dashboard') }}" class="text-blue-500 hover:underline text-sm font-bold">
        &larr; ダッシュボードに戻る
    </a>
</div>
</body>
</html>