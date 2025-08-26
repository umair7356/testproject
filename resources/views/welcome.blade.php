<!DOCTYPE html>
<html>
<head>
    <title>Boxes</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h2 {
            color: #2c3e50;
            border-left: 4px solid #3498db;
            padding-left: 10px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin: 5px 5px 15px 0;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #3498db;
            color: #fff;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-secondary {
            background: #2ecc71;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #27ae60;
        }

        #colors {
            padding: 12px;
            background: #ecf0f1;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: bold;
            color: #2c3e50;
        }

        #boxes {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .box {
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .box:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Colors</h2>
        <div id="colors">Loading...</div>

        <button class="btn btn-primary" onclick="shuffleColors()">Shuffle Colors</button>
        <button class="btn btn-secondary" onclick="sortBoxes()">Sort Boxes</button>

        <h2>Boxes</h2>
        <div id="boxes">Loading...</div>
    </div>

   <script>
    let colors = [];
    let boxes = [];

    async function fetchColors() {
        const res = await fetch('/colors');
        colors = await res.json();
        renderColors();
    }

    async function fetchBoxes() {
        const res = await fetch('/boxes');
        boxes = await res.json();
        renderBoxes();
    }

    function renderColors() {
        document.getElementById('colors').innerHTML = colors.join(', ');
    }

    function renderBoxes() {
        const container = document.getElementById('boxes');
        container.innerHTML = '';
        boxes.forEach(b => {
            const div = document.createElement('div');
            div.className = 'box';
            div.style.height = b.height + 'px';
            div.style.width = b.width + 'px';
            div.style.backgroundColor = b.color;
            container.appendChild(div);
        });
    }

    async function shuffleColors() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        const res = await fetch('/shuffle', { 
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Content-Type': 'application/json'
            }
        });            
        colors = await res.json();
        renderColors();
    }

    async function sortBoxes() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        const res = await fetch('/sort', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ colors })
        });
        boxes = await res.json();
        renderBoxes();
    }

  
    fetchColors();
    fetchBoxes();

    setInterval(fetchBoxes, 5000);
</script>

</body>
</html>
