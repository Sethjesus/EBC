<?php
session_start();
// 檢查是否已登入，若無則踢回 login.php
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    
    <!-- ===== 基礎 SEO (後台用，維持架構) ===== -->
    <title>EBC 業務後台 · 新呈工業管理系統</title>
    <meta name="robots" content="noindex, nofollow"> <!-- 後台不要被搜尋 -->
    <meta name="description" content="新呈工業業務後台管理系統，支援多位業務同時記錄、圖文編輯、歷史查詢。">
    
    <!-- ===== Favicon ===== -->
    <link rel="icon" type="image/png" href="EBC.png">
    <link rel="apple-touch-icon" href="EBC.png">
    
    <!-- Font Awesome 圖示庫 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* ===== 響應式設計基礎 ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Noto Sans TC', Roboto, sans-serif;
        }

        :root {
            --ebc-red: #c62828;
            --dark-bg: #1e2b3a;
            --gray-border: #e6eaef;
            --bg-light: #f0f2f5;
        }

        body {
            background: var(--bg-light);
            padding: 15px;
            overflow-x: hidden;
        }
        
        @media (min-width: 768px) {
            body {
                padding: 20px;
            }
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* ===== 隱藏 Apache/XAMPP 圖示 ===== */
        .apache-logo,
        img[src*="/icons/"],
        img[src*="apache"],
        img[src*="xampp"],
        img[src*="poweredby"],
        img[alt*="Apache"],
        img[alt*="XAMPP"] {
            display: none !important;
        }
        
        body > img:first-child {
            display: none !important;
        }

        /* ===== 頁首 ===== */
        .admin-header {
            background: white;
            padding: 15px 20px;
            border-radius: 16px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
        
        @media (min-width: 576px) {
            .admin-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 20px 30px;
            }
        }

        .admin-header h1 {
            color: var(--ebc-red);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.3rem;
        }
        
        @media (min-width: 768px) {
            .admin-header h1 {
                font-size: 1.5rem;
            }
        }

        .admin-header h1 i {
            background: var(--ebc-red);
            color: white;
            padding: 8px;
            border-radius: 50%;
            font-size: 1rem;
        }

        .back-link {
            text-decoration: none;
            color: #666;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 30px;
            background: #f0f2f5;
            font-size: 0.9rem;
        }

        /* ===== 編輯器卡片 ===== */
        .editor-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 15px;
        }
        
        @media (min-width: 768px) {
            .editor-card {
                padding: 30px;
                margin-bottom: 20px;
            }
        }

        .editor-card h2 {
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ffd966;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.2rem;
        }
        
        @media (min-width: 768px) {
            .editor-card h2 {
                font-size: 1.4rem;
            }
        }

        /* ===== 業務選擇器 (RWD) ===== */
        .sales-selector {
            background: #fff9e6;
            border: 2px solid #ffd966;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        @media (min-width: 576px) {
            .sales-selector {
                flex-direction: row;
                align-items: center;
                padding: 20px;
            }
        }

        .sales-selector label {
            font-weight: 600;
            color: #b45f06;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.95rem;
        }

        .sales-selector input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #ffd966;
            border-radius: 40px;
            font-size: 0.95rem;
            min-width: 0; /* 防止溢出 */
            width: 100%;
        }
        
        @media (min-width: 576px) {
            .sales-selector input {
                width: auto;
            }
        }

        .sales-selector input:focus {
            outline: none;
            border-color: #f1c40f;
            box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.2);
        }

        .sales-badge {
            background: #f1c40f;
            color: #7f6000;
            padding: 6px 12px;
            border-radius: 40px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        /* ===== 圖文編輯器 (RWD) ===== */
        .mixed-editor {
            border: 2px solid #ffd966;
            border-radius: 12px;
            padding: 15px;
            background: #fff9e6;
            min-height: 250px;
        }
        
        @media (min-width: 768px) {
            .mixed-editor {
                min-height: 300px;
                padding: 20px;
            }
        }

        .content-block {
            margin-bottom: 15px;
            position: relative;
            border: 2px dashed transparent;
            transition: all 0.2s;
        }
        
        @media (min-width: 768px) {
            .content-block {
                margin-bottom: 20px;
            }
        }

        .content-block:hover {
            border-color: #f1c40f;
            background: rgba(241, 196, 15, 0.05);
        }

        /* 區塊控制按鈕 (RWD 優化) */
        .block-controls {
            position: absolute;
            top: -10px;
            right: -5px;
            display: flex;
            gap: 3px;
            background: white;
            border-radius: 30px;
            padding: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            z-index: 10;
            opacity: 1; /* 手機版永遠顯示 */
        }
        
        @media (min-width: 768px) {
            .block-controls {
                opacity: 0;
                right: -10px;
            }
            .content-block:hover .block-controls {
                opacity: 1;
            }
        }

        .block-btn {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
            transition: all 0.2s;
        }
        
        @media (min-width: 768px) {
            .block-btn {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }
        }

        .block-up { background: #3498db; }
        .block-down { background: #2ecc71; }
        .block-delete { background: #e74c3c; }

        .text-block {
            background: white;
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ffd966;
        }
        
        @media (min-width: 768px) {
            .text-block {
                padding: 15px;
            }
        }

        .text-block textarea {
            width: 100%;
            min-height: 80px;
            border: none;
            outline: none;
            font-size: 0.95rem;
            line-height: 1.5;
            resize: vertical;
            font-family: inherit;
        }
        
        @media (min-width: 768px) {
            .text-block textarea {
                min-height: 100px;
            }
        }

        .image-block {
            background: white;
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ffd966;
        }

        .image-preview {
            max-width: 100%;
            margin-top: 10px;
            position: relative;
        }

        .image-preview img {
            width: 100%;
            max-height: 200px;
            object-fit: contain;
            border-radius: 8px;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .image-upload-btn {
            background: #eef2f7;
            border: 2px dashed #ffd966;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            color: #666;
            font-size: 0.9rem;
        }

        /* ===== 新增區塊工具列 (RWD) ===== */
        .add-block-toolbar {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px dashed #ffd966;
        }
        
        @media (min-width: 480px) {
            .add-block-toolbar {
                flex-direction: row;
            }
        }

        .add-block-btn {
            flex: 1;
            padding: 12px;
            border: 2px dashed #ffd966;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #b45f06;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        /* ===== 按鈕群組 (RWD) ===== */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 20px;
        }
        
        @media (min-width: 480px) {
            .button-group {
                flex-direction: row;
                flex-wrap: wrap;
            }
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 40px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            width: 100%;
        }
        
        @media (min-width: 480px) {
            .btn {
                width: auto;
                padding: 12px 25px;
            }
        }

        .btn-primary {
            background: var(--ebc-red);
            color: white;
        }

        .btn-secondary {
            background: #eef2f7;
            color: #333;
        }

        .btn-warning {
            background: #f1c40f;
            color: #7f6000;
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        /* ===== 即時預覽 (RWD) ===== */
        .preview-section {
            margin-top: 20px;
            padding: 15px;
            background: #fff9e6;
            border-radius: 12px;
        }

        .preview-content {
            background: white;
            padding: 15px;
            border-radius: 8px;
            min-height: 150px;
        }

        .preview-text {
            margin-bottom: 10px;
            line-height: 1.6;
            white-space: pre-wrap;
            font-size: 0.95rem;
        }

        .preview-image {
            max-width: 100%;
            margin: 10px 0;
        }

        .preview-image img {
            width: 100%;
            max-height: 200px;
            object-fit: contain;
            border-radius: 8px;
        }

        /* ===== 歷史記錄區塊 (RWD) ===== */
        .history-section {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .history-header {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ffd966;
        }
        
        @media (min-width: 576px) {
            .history-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .history-header h2 {
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.2rem;
        }

        .history-list {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ffd966;
            border-radius: 12px;
            padding: 10px;
        }

        .history-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 12px;
            border-bottom: 1px solid #ffe599;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        @media (min-width: 768px) {
            .history-item {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .history-item:hover {
            background: #fff9e6;
        }

        .history-info {
            flex: 1;
        }

        .history-date {
            font-weight: 600;
            color: #b45f06;
            font-size: 0.95rem;
            margin-bottom: 4px;
        }

        .history-preview {
            color: #666;
            font-size: 0.85rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }

        .history-sales {
            color: #c62828;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .history-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .history-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        /* ===== 搜尋框 ===== */
        .search-box {
            padding: 10px 15px;
            border: 2px solid #ffd966;
            border-radius: 30px;
            width: 100%;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        @media (min-width: 576px) {
            .search-box {
                width: 250px;
            }
        }

        /* ===== 統計資訊 (RWD) ===== */
        .stats-bar {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 15px;
            padding: 12px;
            background: #fff9e6;
            border-radius: 12px;
            border: 1px solid #ffd966;
        }
        
        @media (min-width: 480px) {
            .stats-bar {
                flex-direction: row;
            }
        }

        .stat-item {
            flex: 1;
            text-align: center;
            padding: 8px;
            background: white;
            border-radius: 8px;
        }

        .stat-number {
            font-size: 1.3rem;
            font-weight: 600;
            color: #b45f06;
        }

        .stat-label {
            color: #666;
            font-size: 0.8rem;
        }

        /* ===== 儲存狀態 ===== */
        .save-status {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            display: none;
        }

        .save-status.success {
            display: block;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .save-status.error {
            display: block;
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>
                <i class="fas fa-users"></i>
                業務後台 · 多位共用
            </h1>
            <a href="index.html" class="back-link" target="_blank">
                <i class="fas fa-eye"></i> 查看前台
            </a>
        </div>

        <div class="editor-card">
            <h2>
                <i class="fas fa-edit"></i>
                圖文編輯器
            </h2>

            <div class="sales-selector">
                <label>
                    <i class="fas fa-user-tie"></i>
                    業務姓名：
                </label>
                <input type="text" id="salesName" placeholder="請輸入您的姓名" value="業務">
                <div class="sales-badge">
                    <i class="fas fa-pen"></i>
                    每次儲存都會新增記錄
                </div>
            </div>

            <div id="mixed-editor" class="mixed-editor"></div>

            <div class="add-block-toolbar">
                <div class="add-block-btn" onclick="addTextBlock()">
                    <i class="fas fa-font"></i> 新增文字區塊
                </div>
                <div class="add-block-btn" onclick="addImageBlock()">
                    <i class="fas fa-image"></i> 新增圖片區塊
                </div>
            </div>

            <input type="file" id="image-upload" accept="image/*" style="display: none;">

            <div class="button-group">
                <button class="btn btn-primary" onclick="saveNewRecord()">
                    <i class="fas fa-save"></i> 新增記錄
                </button>
                <button class="btn btn-info" onclick="clearAll()">
                    <i class="fas fa-trash"></i> 清空編輯區
                </button>
                <button class="btn btn-secondary" onclick="loadTodayContent()">
                    <i class="fas fa-sync"></i> 重新整理
                </button>
            </div>

            <div id="saveStatus" class="save-status"></div>

            <div class="preview-section">
                <h3><i class="fas fa-eye"></i> 即時預覽</h3>
                <div id="preview-content" class="preview-content"></div>
            </div>
        </div>

        <div class="history-section">
            <div class="history-header">
                <h2>
                    <i class="fas fa-history"></i>
                    所有記錄
                </h2>
                <input type="text" id="searchHistory" class="search-box" placeholder="搜尋日期、業務或內容...">
            </div>

            <div id="statsBar" class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number" id="totalRecords">0</div>
                    <div class="stat-label">總記錄數</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="totalSales">0</div>
                    <div class="stat-label">業務人數</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="todayRecords">0</div>
                    <div class="stat-label">今日記錄</div>
                </div>
            </div>
            
            <div id="historyList" class="history-list">
                <div style="text-align: center; color: #999; padding: 20px;">
                    載入中...
                </div>
            </div>
        </div>
    </div>

    <script>
        let contentBlocks = [];
        let allHistory = [];

        // ===== 區塊操作函數 =====
        function addTextBlock(text = '') {
            contentBlocks.push({
                type: 'text',
                content: text
            });
            renderEditor();
            updatePreview();
        }

        function addImageBlock(imageData = null) {
            if (imageData) {
                contentBlocks.push({
                    type: 'image',
                    content: imageData
                });
                renderEditor();
                updatePreview();
            } else {
                document.getElementById('image-upload').click();
            }
        }

        document.getElementById('image-upload').addEventListener('change', function(e) {
            const files = e.target.files;
            for (let file of files) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    contentBlocks.push({
                        type: 'image',
                        content: event.target.result
                    });
                    renderEditor();
                    updatePreview();
                };
                reader.readAsDataURL(file);
            }
            this.value = '';
        });

        function moveBlockUp(index) {
            if (index > 0) {
                [contentBlocks[index - 1], contentBlocks[index]] = [contentBlocks[index], contentBlocks[index - 1]];
                renderEditor();
                updatePreview();
            }
        }

        function moveBlockDown(index) {
            if (index < contentBlocks.length - 1) {
                [contentBlocks[index], contentBlocks[index + 1]] = [contentBlocks[index + 1], contentBlocks[index]];
                renderEditor();
                updatePreview();
            }
        }

        function deleteBlock(index) {
            contentBlocks.splice(index, 1);
            renderEditor();
            updatePreview();
        }

        function updateTextBlock(index, value) {
            contentBlocks[index].content = value;
            updatePreview();
        }

        function renderEditor() {
            const editor = document.getElementById('mixed-editor');
            let html = '';

            contentBlocks.forEach((block, index) => {
                if (block.type === 'text') {
                    html += `
                        <div class="content-block">
                            <div class="block-controls">
                                <button class="block-btn block-up" onclick="moveBlockUp(${index})" ${index === 0 ? 'disabled style="opacity:0.3"' : ''}>
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                                <button class="block-btn block-down" onclick="moveBlockDown(${index})" ${index === contentBlocks.length - 1 ? 'disabled style="opacity:0.3"' : ''}>
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                                <button class="block-btn block-delete" onclick="deleteBlock(${index})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="text-block">
                                <textarea placeholder="輸入文字內容..." oninput="updateTextBlock(${index}, this.value)">${block.content || ''}</textarea>
                            </div>
                        </div>
                    `;
                } else if (block.type === 'image') {
                    html += `
                        <div class="content-block">
                            <div class="block-controls">
                                <button class="block-btn block-up" onclick="moveBlockUp(${index})" ${index === 0 ? 'disabled style="opacity:0.3"' : ''}>
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                                <button class="block-btn block-down" onclick="moveBlockDown(${index})" ${index === contentBlocks.length - 1 ? 'disabled style="opacity:0.3"' : ''}>
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                                <button class="block-btn block-delete" onclick="deleteBlock(${index})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="image-block">
                                <div class="image-preview">
                                    <img src="${block.content}" alt="上傳的圖片">
                                </div>
                                <div class="image-upload-btn" onclick="replaceImage(${index})">
                                    <i class="fas fa-sync"></i> 更換圖片
                                </div>
                            </div>
                        </div>
                    `;
                }
            });

            if (contentBlocks.length === 0) {
                html = '<div style="text-align: center; color: #999; padding: 30px;">點擊下方按鈕新增文字或圖片區塊</div>';
            }

            editor.innerHTML = html;
        }

        function replaceImage(index) {
            const input = document.getElementById('image-upload');
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function(event) {
                    contentBlocks[index].content = event.target.result;
                    renderEditor();
                    updatePreview();
                };
                reader.readAsDataURL(file);
                input.value = '';
            };
            input.click();
        }

        function updatePreview() {
            const preview = document.getElementById('preview-content');
            let html = '';

            contentBlocks.forEach(block => {
                if (block.type === 'text') {
                    html += `<div class="preview-text">${block.content.replace(/\n/g, '<br>') || '（空白）'}</div>`;
                } else if (block.type === 'image') {
                    html += `
                        <div class="preview-image">
                            <img src="${block.content}" alt="圖片">
                        </div>
                    `;
                }
            });

            if (contentBlocks.length === 0) {
                html = '<div style="color: #999;">尚未加入任何內容</div>';
            }

            preview.innerHTML = html;
        }

        function clearAll() {
            if (confirm('確定要清空編輯區嗎？')) {
                contentBlocks = [];
                renderEditor();
                updatePreview();
            }
        }

        // ===== 儲存功能 =====
        async function saveNewRecord() {
            const salesName = document.getElementById('salesName').value.trim() || '匿名業務';
            
            if (contentBlocks.length === 0) {
                alert('請先輸入內容再儲存');
                return;
            }

            const today = new Date();
            const dateStr = today.toISOString().split('T')[0];
            const displayDate = today.toLocaleString('zh-TW');
            
            const saveData = {
                id: Date.now(),
                date: dateStr,
                displayDate: displayDate,
                salesPerson: salesName,
                blocks: [...contentBlocks]
            };

            try {
                let history = [];
                try {
                    const response = await fetch('history.json');
                    history = await response.json();
                } catch (e) {
                    console.log('建立新的歷史記錄');
                }

                history.push(saveData);
                history.sort((a, b) => b.id - a.id);

                const saveResponse = await fetch('save_history.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(history)
                });

                const result = await saveResponse.json();
                
                const statusDiv = document.getElementById('saveStatus');
                if (result.success) {
                    statusDiv.className = 'save-status success';
                    statusDiv.innerHTML = `✅ 已新增記錄！<br>時間：${displayDate}<br>業務：${salesName}`;
                    
                    await loadHistory();
                    
                    if (confirm('記錄已儲存！是否清空編輯區繼續新增？')) {
                        contentBlocks = [];
                        renderEditor();
                        updatePreview();
                    }
                } else {
                    statusDiv.className = 'save-status error';
                    statusDiv.innerHTML = '❌ 儲存失敗，請重試';
                }
                
                setTimeout(() => {
                    statusDiv.style.display = 'none';
                }, 5000);
                
            } catch (error) {
                console.error('儲存失敗:', error);
                const statusDiv = document.getElementById('saveStatus');
                statusDiv.className = 'save-status error';
                statusDiv.innerHTML = '❌ 連線錯誤，請檢查網路';
                setTimeout(() => {
                    statusDiv.style.display = 'none';
                }, 3000);
            }
        }

        async function loadTodayContent() {
            try {
                const response = await fetch('history.json');
                const history = await response.json();
                
                const today = new Date().toISOString().split('T')[0];
                const todayRecords = history.filter(item => item.date === today);
                
                if (todayRecords.length > 0) {
                    const latestToday = todayRecords.sort((a, b) => b.id - a.id)[0];
                    contentBlocks = latestToday.blocks || [];
                    document.getElementById('salesName').value = latestToday.salesPerson || '業務';
                    renderEditor();
                    updatePreview();
                    
                    alert(`已載入今日最新記錄（今日共有 ${todayRecords.length} 筆）`);
                } else {
                    alert('今天尚無記錄');
                }
                
            } catch (error) {
                console.log('讀取失敗');
            }
        }

        async function loadHistory() {
            try {
                const response = await fetch('history.json');
                allHistory = await response.json();
                displayHistory(allHistory);
                updateStats(allHistory);
            } catch (error) {
                document.getElementById('historyList').innerHTML = `
                    <div style="text-align: center; color: #999; padding: 20px;">
                        尚無歷史記錄
                    </div>
                `;
            }
        }

        function updateStats(history) {
            const totalRecords = history.length;
            const uniqueSales = new Set(history.map(item => item.salesPerson)).size;
            const today = new Date().toISOString().split('T')[0];
            const todayRecords = history.filter(item => item.date === today).length;
            
            document.getElementById('totalRecords').textContent = totalRecords;
            document.getElementById('totalSales').textContent = uniqueSales;
            document.getElementById('todayRecords').textContent = todayRecords;
        }

        // ===== 顯示歷史記錄（最新的在上面）=====
        function displayHistory(history) {
            const historyList = document.getElementById('historyList');
            
            if (!history || history.length === 0) {
                historyList.innerHTML = `
                    <div style="text-align: center; color: #999; padding: 20px;">
                        尚無歷史記錄
                    </div>
                `;
                return;
            }

            let html = '';
            const sortedHistory = [...history].sort((a, b) => b.id - a.id);
            
            sortedHistory.forEach((item, index) => {
                let previewText = '';
                if (item.blocks && item.blocks.length > 0) {
                    const textBlocks = item.blocks.filter(b => b.type === 'text');
                    if (textBlocks.length > 0) {
                        previewText = textBlocks[0].content.substring(0, 30);
                        if (textBlocks[0].content.length > 30) previewText += '...';
                    } else {
                        previewText = '[純圖片]';
                    }
                } else {
                    previewText = '（空白）';
                }
                
                const imageCount = item.blocks ? item.blocks.filter(b => b.type === 'image').length : 0;
                const displayDate = item.displayDate || item.date;
                const salesName = item.salesPerson || '未知業務';
                
                html += `
                    <div class="history-item" onclick="viewHistoryItem('${item.id}')">
                        <div class="history-info">
                            <div class="history-date">${displayDate}</div>
                            <div class="history-preview">${previewText}</div>
                            <div class="history-sales">
                                <i class="fas fa-user"></i> ${salesName}
                                <span style="margin-left:10px; color:#888;">📷 ${imageCount}</span>
                            </div>
                        </div>
                        <div class="history-actions" onclick="event.stopPropagation()">
                            <button class="history-btn btn-delete" onclick="deleteHistoryItem('${item.id}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            
            historyList.innerHTML = html;
        }

        async function viewHistoryItem(id) {
            try {
                const response = await fetch('history.json');
                const history = await response.json();
                
                const item = history.find(h => h.id == id);
                
                if (item && item.blocks) {
                    contentBlocks = item.blocks;
                    document.getElementById('salesName').value = item.salesPerson || '業務';
                    renderEditor();
                    updatePreview();
                    
                    document.querySelector('.editor-card').scrollIntoView({ behavior: 'smooth' });
                }
            } catch (error) {
                alert('讀取失敗');
            }
        }

        async function deleteHistoryItem(id) {
            if (!confirm('確定要刪除這筆記錄嗎？')) {
                return;
            }

            try {
                const response = await fetch('history.json');
                let history = await response.json();
                
                history = history.filter(item => item.id != id);
                
                const saveResponse = await fetch('save_history.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(history)
                });

                const result = await saveResponse.json();
                
                if (result.success) {
                    alert('刪除成功');
                    await loadHistory();
                } else {
                    alert('刪除失敗');
                }
                
            } catch (error) {
                console.error('刪除失敗:', error);
                alert('刪除失敗');
            }
        }

        // 搜尋功能
        document.getElementById('searchHistory').addEventListener('keyup', function(e) {
            const searchText = e.target.value.toLowerCase();
            
            if (!searchText) {
                displayHistory(allHistory);
                return;
            }
            
            const filtered = allHistory.filter(item => {
                return (item.date && item.date.includes(searchText)) ||
                       (item.displayDate && item.displayDate.toLowerCase().includes(searchText)) ||
                       (item.salesPerson && item.salesPerson.toLowerCase().includes(searchText)) ||
                       (item.blocks && JSON.stringify(item.blocks).toLowerCase().includes(searchText));
            });
            
            const sortedFiltered = [...filtered].sort((a, b) => b.id - a.id);
            displayHistory(sortedFiltered);
        });

        window.onload = function() {
            addTextBlock('');
            loadHistory();
        }
    </script>
</body>
</html>