<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lesson Editor | Eduktaktika</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            overflow: hidden; /* Prevent scrollbars */
        }

        body {
            min-height: 100vh;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex; align-items: center; background: #fff; border-bottom: 1px solid #e0e0e0; height: 64px; padding: 0 24px;
        }
        .logo { font-weight: bold; font-size: 1.3rem; display: flex; align-items: center; gap: 8px; }
        .nav { display: flex; gap: 32px; margin-left: 48px; }
        .nav a {
            text-decoration: none; color: #232946; font-weight: 600; padding: 8px 18px; border-radius: 8px; display: flex; align-items: center; gap: 7px;
            transition: background 0.15s, color 0.15s;
        }
        .nav a.active, .nav a:hover { background: #e3f0ff; color:rgb(0, 0, 0); }
        .present-btn { margin-left: auto; background: #b39ddb; color: #fff; border: none; border-radius: 8px; padding: 10px 22px; font-weight: 600; cursor: pointer; }
        .editor-layout {
            flex: 1 1 auto;
            display: flex;
            height: calc(100vh - 64px);
            min-height: 0;
            min-width: 0;
            overflow: hidden;
        }
        .sidebar {
            min-width: 180px;
            width: 220px;
            max-width: 260px;
            height: 100%;
            overflow-y: auto;
            background: #f4f8ff; border-right: 1px solid #e0e0e0; padding: 24px 12px; display: flex; flex-direction: column; gap: 32px;
        }
        .sidebar h4 { margin: 0 0 18px 0; color:rgb(0, 0, 0); font-size: 1.1rem; }
        .sidebar-group { margin-bottom: 18px; }
        .sidebar-label { font-size: 1rem; color:rgb(0, 0, 0); margin-bottom: 7px; }
        .sidebar button, .sidebar input[type="file"] {
            display: block; width: 100%; margin-bottom: 7px; padding: 7px 0; border: none; border-radius: 6px; background: #fff; color: #232946; cursor: pointer; font-size: 1rem;
            transition: background 0.15s;
        }
        .sidebar button:hover { background: #e3f0ff; }
        .sidebar .shape-btn { font-size: 1.4rem; width: 40px; display: inline-block; margin-right: 6px; }
        .main-area {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f7f9fb;
            min-width: 0;
            min-height: 0;
            height: 100%;
            overflow: hidden;
        }
        .breadcrumbs { margin: 18px 0 0 0; color: #888; font-size: 1rem; width: 100%; }
        .breadcrumbs b { color: #232946; }
        .editor-content {
            flex: 1 1 auto;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 24px;
            min-height: 0;
            min-width: 0;
            overflow: hidden;
        }
        .canvas-area {
            padding: 16px;
            min-height: 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1 1 auto;
            overflow: hidden;
            margin-left: 20px;
            margin-top: 20px;
        }
        .canvas {
            width: 100%;
            max-width: 700px;
            height: 100%;
            max-height: 340px;
            aspect-ratio: 16/9;
            background:rgb(255, 255, 255);
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            flex: 1 1 auto;
            min-width: 0;
            min-height: 0;
            margin-bottom: 12px;
            resize: none; /* We'll handle resizing manually */
        }
        .slides-bar { display: flex; gap: 12px; margin: 18px 0 0 0; }
        .slide-thumb { width: 110px; height: 60px; background:rgb(255, 255, 255); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; cursor: pointer; border: 2px solid transparent; }
        .slide-thumb.active, .slide-thumb:hover { border-color:rgb(0, 0, 0); }
        .undo-redo-bar { display: flex; gap: 12px; margin: 18px 0 0 0; }
        .undo-redo-bar button { background: #fff; border: 1px solid #e0e0e0; border-radius: 6px; padding: 7px 18px; cursor: pointer; font-weight: 600; }
        .undo-redo-bar button:hover { background: #e3f0ff; }
        .rightbar {
            width: 240px;
            min-width: 160px;
            max-width: 320px;
            background: #fff;
            border-left: 1px solid #e0e0e0;
            padding: 16px 8px;
            border-radius: 0 18px 18px 0;
            box-shadow: 0 2px 8px #e0e0e055;
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-height: 0;
            height: 100%;
            overflow-y: auto;
        }
        .rightbar label { font-weight: 600; color: #232946; margin-bottom: 6px; display: block; }
        .rightbar .position-btns, .rightbar .layer-btns, .rightbar .text-btns, .rightbar .align-btns {
            display: flex; gap: 6px; margin-bottom: 10px;
        }
        .rightbar button, .rightbar select, .rightbar input[type="number"] {
            border: 1px solid #e0e0e0; border-radius: 5px; background: #f4f8ff; padding: 6px 10px; font-size: 1rem; cursor: pointer;
        }
        .rightbar button.selected, .rightbar button:focus { background: #e3f0ff; }
        .rightbar .color-btn { width: 24px; height: 24px; border-radius: 4px; border: none; background: #388e3c; }
        @media (max-width: 1200px) {
            .canvas { max-width: 90vw; max-height: 40vw; }
            .rightbar { width: 180px; }
            .sidebar { width: 140px; }
        }

        @media (max-width: 900px) {
            .editor-layout { flex-direction: column; height: auto; }
            .sidebar, .rightbar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; }
            .main-area { flex-direction: column; align-items: stretch; }
            .editor-content { flex-direction: column; align-items: stretch; gap: 12px; }
            .canvas-area { max-width: 100vw; }
            .canvas { max-width: 98vw; max-height: 40vw; }
        }

        @media (max-width: 600px) {
            .canvas { max-width: 100vw; max-height: 56vw; }
            .sidebar, .rightbar { padding: 8px 2px; }
        }
    </style>
</head>
<body>
    <!-- The tab navigation/header is now included from header.php -->
    <div class="editor-layout">
        <aside class="sidebar">
            <h4>Elements</h4>
            <div class="sidebar-group">
                <div class="sidebar-label">Text</div>
                <button class="add-headline">Headline</button>
                <button class="add-body">Body Text</button>
            </div>
            <div class="sidebar-group">
                <div class="sidebar-label">Images</div>
                <button class="upload-img">Upload</button>
                <button class="img-url">From URL</button>
            </div>
            <div class="sidebar-group">
                <div class="sidebar-label">Shapes</div>
                <button class="shape-btn" data-shape="rect">■</button>
                <button class="shape-btn" data-shape="circle">●</button>
                <button class="shape-btn" data-shape="star">★</button>
                <button class="shape-btn" data-shape="triangle">▲</button>
            </div>
            <div class="sidebar-group">
                <div class="sidebar-label">Background</div>
                <button class="bg-color">Color</button>
                <button class="bg-url">From URL</button>
            </div>
        </aside>
        <div class="main-area">
            <div class="breadcrumbs">Lesson / <b>Lesson 1</b></div>
            <div class="editor-content">
                <div class="canvas-area">
                    <div class="canvas" id="canvas">
                        <!-- Dynamic content goes here -->
                    </div>
                    <div class="slides-bar">
                        <div class="slide-thumb active">1</div>
                        <div class="slide-thumb">2</div>
                        <div class="slide-thumb">3</div>
                        <div class="slide-thumb">4</div>
                    </div>
                    <div class="undo-redo-bar">
                        <button id="undo-btn">Undo</button>
                        <button id="redo-btn">Redo</button>
                    </div>
                </div>
                <aside class="rightbar">
                    <label>Position</label>
                    <div class="position-btns">
                        <button title="Align Left"><i class="fa fa-align-left"></i></button>
                        <button title="Align Center"><i class="fa fa-align-center"></i></button>
                        <button title="Align Right"><i class="fa fa-align-right"></i></button>
                        <button title="Align Top"><i class="fa fa-arrow-up"></i></button>
                        <button title="Align Middle"><i class="fa fa-arrows-alt-v"></i></button>
                        <button title="Align Bottom"><i class="fa fa-arrow-down"></i></button>
                    </div>
                    <label>Layer</label>
                    <div class="layer-btns">
                        <button title="Send Backward"><i class="fa fa-arrow-down"></i></button>
                        <button title="Bring Forward"><i class="fa fa-arrow-up"></i></button>
                        <button title="Delete"><i class="fa fa-trash"></i></button>
                    </div>
                    <label>Text</label>
                    <div>
                        <select>
                            <option>Inter</option>
                            <option>Arial</option>
                            <option>Times</option>
                        </select>
                        <input type="number" value="24" min="8" max="120" style="width:50px;">
                    </div>
                    <div class="text-btns">
                        <button><b>B</b></button>
                        <button><i>I</i></button>
                        <button><u>U</u></button>
                        <button class="color-btn"></button>
                    </div>
                    <div class="align-btns">
                        <button><i class="fa fa-align-left"></i></button>
                        <button><i class="fa fa-align-center"></i></button>
                        <button><i class="fa fa-align-right"></i></button>
                        <button><i class="fa fa-align-justify"></i></button>
                    </div>
                </aside>
            </div>
        </div>
    </div>
    <script>
    // Example: Add headline
    document.querySelector('.add-headline').onclick = function() {
        const h = document.createElement('h1');
        h.textContent = 'ACTIVITY';
        h.style.position = 'absolute';
        h.style.left = '40px';
        h.style.top = '40px';
        h.style.fontFamily = 'Inter, serif';
        h.style.fontWeight = 'bold';
        h.style.fontSize = '2.5rem';
        h.contentEditable = true;
        document.getElementById('canvas').appendChild(h);
    };
    // Example: Add body text
    document.querySelector('.add-body').onclick = function() {
        const p = document.createElement('p');
        p.textContent = 'Body Text';
        p.style.position = 'absolute';
        p.style.left = '40px';
        p.style.top = '100px';
        p.style.fontFamily = 'Inter, serif';
        p.style.fontSize = '1.2rem';
        p.contentEditable = true;
        document.getElementById('canvas').appendChild(p);
    };
    // Example: Add shape
    document.querySelectorAll('.shape-btn').forEach(btn => {
        btn.onclick = function() {
            const shape = btn.dataset.shape;
            const el = document.createElement('div');
            el.style.position = 'absolute';
            el.style.left = '120px';
            el.style.top = '120px';
            el.style.width = '60px';
            el.style.height = '60px';
            el.style.background = '#b7cdb1';
            el.style.opacity = '0.7';
            el.style.display = 'flex';
            el.style.alignItems = 'center';
            el.style.justifyContent = 'center';
            if (shape === 'circle') {
                el.style.borderRadius = '50%';
            } else if (shape === 'star') {
                el.innerHTML = '★';
                el.style.background = 'none';
                el.style.fontSize = '2.5rem';
            } else if (shape === 'triangle') {
                el.style.width = '0';
                el.style.height = '0';
                el.style.borderLeft = '30px solid transparent';
                el.style.borderRight = '30px solid transparent';
                el.style.borderBottom = '60px solid #b7cdb1';
                el.style.background = 'none';
            }
            document.getElementById('canvas').appendChild(el);
        };
    });
    </script>
</body>
</html>