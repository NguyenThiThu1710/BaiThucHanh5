<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài 9 - Hệ thống tin tức AJAX JSON</title>

    <style>
        :root {
            --bg: #000;
            --card: #020202;
            --text: #fff;
            --blue: #00e5ff;
            --pink: #ff00c8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: "Times New Roman", Times, serif;
            overflow: hidden;
        }

        .page {
            width: 100%;
            height: 100vh;
            padding: 24px 36px;
            display: flex;
            flex-direction: column;
        }

        h2 {
            margin: 0 0 22px;
            text-align: center;
            font-size: 38px;
            color: #fff;
            letter-spacing: .5px;
        }

        .search-box {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 16px;
            margin-bottom: 18px;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 14px 16px;
            border-radius: 7px;
            border: 2px solid var(--blue);
            outline: none;
            background: #000;
            color: #fff;
            font-family: "Times New Roman", Times, serif;
            font-size: 18px;
            box-shadow: 0 0 8px rgba(0,229,255,.85);
        }

        input::placeholder {
            color: #d6d6d6;
        }

        input:focus,
        select:focus {
            box-shadow:
                0 0 10px rgba(0,229,255,1),
                0 0 18px rgba(0,229,255,.55);
        }

        #loading {
            display: none;
            color: yellow;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 14px;
        }

        #news-container {
            flex: 1;
            overflow-y: auto;
            padding-right: 10px;
        }

        .news-item {
            background: rgba(0,0,0,.92);
            border-radius: 14px;
            border: 2px solid transparent;
            background-image:
                linear-gradient(#020202, #020202),
                linear-gradient(90deg, var(--blue), var(--pink));
            background-origin: border-box;
            background-clip: padding-box, border-box;
            box-shadow:
                0 0 10px rgba(0,229,255,.75),
                0 0 18px rgba(255,0,200,.35);
            padding: 22px;
            margin-bottom: 18px;
        }

        .news-item h3 {
            margin: 0 0 12px;
            font-size: 28px;
            color: #fff;
            text-shadow: 0 0 8px rgba(255,255,255,.8);
        }

        .news-item p {
            font-size: 18px;
            line-height: 1.6;
        }

        .category {
            color: var(--blue);
            font-weight: bold;
        }

        .date {
            color: #ccc;
            font-size: 15px;
        }

        #load-more {
            width: 100%;
            padding: 14px 16px;
            margin-top: 16px;
            border-radius: 7px;
            border: 2px solid var(--blue);
            background: #000;
            color: #fff;
            font-family: "Times New Roman", Times, serif;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 0 8px rgba(0,229,255,.85);
            transition: .25s ease;
        }

        #load-more:hover {
            transform: translateY(-2px);
            border-color: var(--pink);
            box-shadow:
                0 0 10px rgba(255,0,200,.9),
                0 0 18px rgba(255,0,200,.55);
        }

        #news-container::-webkit-scrollbar {
            width: 10px;
        }

        #news-container::-webkit-scrollbar-thumb {
            background: var(--blue);
            border-radius: 10px;
        }

        #news-container::-webkit-scrollbar-track {
            background: #111;
        }
    </style>
</head>
<body>

<div class="page">
    <h2>Hệ thống tin tức AJAX - JSON - SECURITY</h2>

    <div class="search-box">
        <input type="text" id="keyword" placeholder="Nhập từ khóa tìm kiếm...">

        <select id="category">
            <option value="">Tất cả danh mục</option>
            <option value="Công nghệ">Công nghệ</option>
            <option value="Đời sống">Đời sống</option>
            <option value="Thể thao">Thể thao</option>
        </select>
    </div>

    <div id="loading">Đang tải dữ liệu...</div>

    <div id="news-container"></div>

    <button id="load-more">Xem thêm</button>
</div>

<script>
    let offset = 0;
    const limit = 5;
    let debounceTimer;

    function loadNews(reset = false) {
        const keyword = document.getElementById("keyword").value;
        const category = document.getElementById("category").value;
        const container = document.getElementById("news-container");
        const loading = document.getElementById("loading");
        const loadMoreBtn = document.getElementById("load-more");

        if (reset) {
            offset = 0;
            container.innerHTML = "";
            loadMoreBtn.style.display = "block";
        }

        loading.style.display = "block";

        const xhr = new XMLHttpRequest();

        xhr.onreadystatechange = function () {
            if (this.readyState === 4) {
                loading.style.display = "none";

                if (this.status === 200) {
                    try {
                        const data = JSON.parse(this.responseText);

                        renderNews(data.news);

                        offset += data.news.length;

                        if (data.news.length < limit) {
                            loadMoreBtn.style.display = "none";
                        }
                    } catch (e) {
                        container.innerHTML = "<p style='color:red;font-size:22px;'>Lỗi dữ liệu JSON từ server.</p>";
                    }
                } else {
                    container.innerHTML = "<p style='color:red;font-size:22px;'>Không thể tải dữ liệu.</p>";
                }
            }
        };

        const url = "get_news.php?keyword=" + encodeURIComponent(keyword)
            + "&category=" + encodeURIComponent(category)
            + "&offset=" + offset
            + "&limit=" + limit
            + "&nocache=" + Math.random();

        xhr.open("GET", url, true);
        xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
        xhr.send();
    }

    function renderNews(newsList) {
        const container = document.getElementById("news-container");

        if (!newsList || newsList.length === 0) {
            if (offset === 0) {
                container.innerHTML = "<p style='font-size:22px;'>Không tìm thấy tin tức phù hợp.</p>";
            }
            return;
        }

        newsList.forEach(function (item) {
            const div = document.createElement("div");
            div.className = "news-item";

            div.innerHTML = `
                <h3>${item.title}</h3>
                <p class="category">Danh mục: ${item.category}</p>
                <p>${item.summary}</p>
                <small class="date">Ngày đăng: ${item.created_at}</small>
            `;

            container.appendChild(div);
        });
    }

    document.getElementById("keyword").onkeyup = function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            loadNews(true);
        }, 500);
    };

    document.getElementById("category").onchange = function () {
        loadNews(true);
    };

    document.getElementById("load-more").onclick = function () {
        loadNews(false);
    };

    loadNews(true);
</script>

</body>
</html>