<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Subhasish Drawing Board</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            text-align: center;
        }

        .toolbar {
            background: #fff;
            padding: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }

        canvas {
            border: 2px solid #000;
            background: #fff;
            cursor: crosshair;
        }

        button,
        select,
        input {
            margin: 5px;
            padding: 6px 10px;
        }
    </style>
</head>

<body>

    <h2>🧑‍🏫 Advanced Smart Drawing Board by subhasish</h2>

    <div class="toolbar">
        🎨 Color: <input type="color" id="colorPicker" value="#000000">

        🖌 Brush:
        <input type="range" id="brushSize" min="1" max="30" value="3">

        🔺 Shape:
        <select id="shape">
            <option value="free">Free Draw</option>
            <option value="line">Line</option>
            <option value="rect">Rectangle</option>
            <option value="circle">Circle</option>
            <option value="triangle">Triangle</option>
            <option value="text">Text</option>
        </select>

        <button onclick="setTool('draw')">✏ Pencil</button>
        <button onclick="setTool('eraser')">🧽 Eraser</button>
        <!-- <button onclick="toggleGrid()">🧮 Grid</button> -->
        <button onclick="undo()">↩ Undo</button>
        <button onclick="redo()">↪ Redo</button>
        <button onclick="clearCanvas()">🗑 Clear</button>
        <button onclick="saveImage()">💾 Save</button>
    </div>

    <canvas id="canvas" width="1000" height="550"></canvas>

    <script>
        const canvas = document.getElementById("canvas");
        const ctx = canvas.getContext("2d");

        let drawing = false;
        let tool = "draw";
        let startX = 0;
        let startY = 0;
        let snapshot = null;
        let history = [];
        let redoStack = [];
        let showGrid = false;

        // Tool select
        function setTool(t) {
            tool = t;
        }

        // Save history for undo
        function saveHistory() {
            history.push(canvas.toDataURL());
            if (history.length > 50) history.shift();
            redoStack = [];
        }

        canvas.addEventListener("mousedown", (e) => {
            const rect = canvas.getBoundingClientRect();
            startX = e.clientX - rect.left;
            startY = e.clientY - rect.top;

            const shape = document.getElementById("shape").value;

            if (shape === "text") {
                let text = prompt("Enter Text:");
                if (text) {
                    ctx.fillStyle = document.getElementById("colorPicker").value;
                    ctx.font = "20px Arial";
                    ctx.fillText(text, startX, startY);
                    saveHistory();
                }
                return;
            }

            drawing = true;
            snapshot = ctx.getImageData(0, 0, canvas.width, canvas.height);
            saveHistory();
        });

        canvas.addEventListener("mouseup", () => {
            drawing = false;
            ctx.beginPath();
        });

        canvas.addEventListener("mousemove", (e) => {
            if (!drawing) return;

            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const color = document.getElementById("colorPicker").value;
            const size = document.getElementById("brushSize").value;
            const shape = document.getElementById("shape").value;

            ctx.lineWidth = size;
            ctx.lineCap = "round";

            if (tool === "eraser") {
                ctx.globalCompositeOperation = "destination-out";
            } else {
                ctx.globalCompositeOperation = "source-over";
                ctx.strokeStyle = color;
                ctx.fillStyle = color;
            }

            ctx.putImageData(snapshot, 0, 0);

            if (shape === "free") {
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(x, y);
                ctx.stroke();
                startX = x;
                startY = y;
                snapshot = ctx.getImageData(0, 0, canvas.width, canvas.height);
            } else if (shape === "line") {
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(x, y);
                ctx.stroke();
            } else if (shape === "rect") {
                ctx.strokeRect(startX, startY, x - startX, y - startY);
            } else if (shape === "circle") {
                let radius = Math.sqrt(Math.pow(x - startX, 2) + Math.pow(y - startY, 2));
                ctx.beginPath();
                ctx.arc(startX, startY, radius, 0, Math.PI * 2);
                ctx.stroke();
            } else if (shape === "triangle") {
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(x, y);
                ctx.lineTo(startX * 2 - x, y);
                ctx.closePath();
                ctx.stroke();
            }
        });

        // Undo
        function undo() {
            if (history.length > 0) {
                redoStack.push(history.pop());
                let img = new Image();
                img.src = history[history.length - 1] || "";
                img.onload = () => {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0);
                };
            }
        }

        // Redo
        function redo() {
            if (redoStack.length > 0) {
                let data = redoStack.pop();
                history.push(data);
                let img = new Image();
                img.src = data;
                img.onload = () => ctx.drawImage(img, 0, 0);
            }
        }

        // Clear
        function clearCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        // Grid toggle
        function toggleGrid() {
            showGrid = !showGrid;
            drawGrid();
        }

        function drawGrid() {
            if (!showGrid) return;
            ctx.strokeStyle = "#e0e0e0";
            ctx.lineWidth = 1;
            for (let i = 0; i < canvas.width; i += 20) {
                ctx.beginPath();
                ctx.moveTo(i, 0);
                ctx.lineTo(i, canvas.height);
                ctx.stroke();
            }
            for (let j = 0; j < canvas.height; j += 20) {
                ctx.beginPath();
                ctx.moveTo(0, j);
                ctx.lineTo(canvas.width, j);
                ctx.stroke();
            }
        }

        // Save Image to PHP
        function saveImage() {
            const image = canvas.toDataURL("image/png");

            fetch("../save_drawing.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        image: image
                    })
                })
                .then(res => res.text())
                .then(data => {
                    alert("Drawing Saved Successfully!");
                });
        }
    </script>

</body>

</html>