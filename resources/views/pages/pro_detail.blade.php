@extends('layout')
@section('content')
   <style>
.course-container {
    display: flex;
    flex-wrap: nowrap; /* Đảm bảo hai phần nằm cùng hàng */
    justify-content: space-between;
    margin: 20px;
    width: 100%;
}

.video-section {
    flex: 45%; /* Chiếm 45% màn hình */
    padding: 20px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.video-section iframe,
.video-section video {
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9; /* Đảm bảo tỷ lệ màn hình chuẩn */
    border-radius: 8px;
}

.content-section {
    flex: 52%; /* Chiếm 55% màn hình */
    padding: 40px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    max-height: 600px;
    overflow-y: auto;

}

.content-section h1 {
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

.accordion {
    border-top: 1px solid #ddd;
}

.accordion-item {
    margin-bottom: 15px;
    border-bottom: 1px solid #ddd;
}

.accordion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    padding: 10px 0;
    font-weight: bold;
    color: #444;
}

.accordion-content {
    list-style: none;
    margin: 0;
    padding: 0;
}

.lesson {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-top: 1px solid #f0f0f0;
    color: #555;
}

.lesson.locked {
    color: #aaa;
}

.lesson.locked span:last-child {
    color: #aaa;
}

.lesson:hover {
    color: #007bff;
    cursor: pointer;
}

   </style>
</head>
<body>
    <div class="course-container">
        <!-- Video player section -->
        <div class="video-section">
            @php
                // Nhập link YouTube hoặc link file MP4
                $videoSource = "https://www.youtube.com/watch?v=eIrMbAQSU34"; // 🔹 Thay bằng link YouTube của bạn

                // Kiểm tra xem có phải YouTube không
                function isYoutubeUrl($url) {
                    return preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches) ? $matches[1] : false;
                }

                $youtubeId = isYoutubeUrl($videoSource);
            @endphp

            @if ($youtubeId)
                <iframe 
                    src="https://www.youtube.com/embed/{{ $youtubeId }}"
                    frameborder="0" allowfullscreen>
                </iframe>
            @else
                <video controls>
                    <source src="{{ $videoSource }}" type="video/mp4">
                    Trình duyệt của bạn không hỗ trợ phát video.
                </video>
            @endif
            <div id="subtitles"></div>
        </div>

        <!-- Course content -->
        <div class="content-section">
            <h1>Nội dung khóa học</h1>
            <div class="accordion">
                <!-- Accordion item -->
                <div class="accordion-item">
                    <div class="accordion-header">
                        <h3>{{ $product->Pro_name }}</h3>
                        <p>Mô tả: {{ $product->description }}</p>
                        <p>0/9 | 1:46:19</p>
                    </div>
                    <ul class="accordion-content">
                        <li class="lesson">
                            <span>1. Giới thiệu</span>
                            <span>01:48</span>
                        </li>
                        <li class="lesson locked">
                            <span>2. IIFE là gì?</span>
                            <span>23:57</span>
                        </li>
                        <li class="lesson">
                            <span> Giới thiệu 1</span>
                            <span>01:48</span>
                        </li>
                        <li class="lesson">
                            <span>1. Giới thiệu 2</span>
                            <span>01:48</span>
                        </li>
                        <li class="lesson">
                            <span>1. Giới thiệu 3</span>
                            <span>01:48</span>
                        </li>
                        <li class="lesson">
                            <span>1. Giới thiệu 4</span>
                            <span>01:48</span>
                        </li>
                        <li class="lesson">
                            <span>. Giới thiệu 5</span>
                            <span>01:48</span>
                        </li>
                    </ul>
                </div>

                <!-- Add more accordion items -->
            </div>
        </div>
    </div>
</body>
<script>
    document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', () => {
            const content = header.nextElementSibling;
            content.style.display = content.style.display === 'block' ? 'none' : 'block';
        });
    });
</script>
<script>
    fetch('subtitles.json') // Lấy phụ đề JSON từ server
        .then(response => response.json())
        .then(subtitles => {
            let video = document.getElementById('youtube-video');
            let subtitleDiv = document.getElementById('subtitles');

            function showSubtitle() {
                let currentTime = video.currentTime;
                let subtitle = subtitles.find(s => currentTime >= s.start && currentTime <= s.end);
                subtitleDiv.innerHTML = subtitle ? subtitle.text : '';
            }

            setInterval(showSubtitle, 500); // Cập nhật phụ đề mỗi 500ms
        });
</script>
@endsection
