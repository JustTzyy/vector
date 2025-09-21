@extends('layouts.app')

@section('content')
<div class="container mt-5">
  <h2 class="text-center text-white mb-4">✨ Vector Calculator ✨</h2>

  <div class="card p-4 shadow">
    <!-- Dynamic Vector Inputs -->
    <div id="vectorInputs">
      <h5>Vector 1</h5>
      <div class="row mb-3 vector-row">
        <div class="col"><input type="number" class="form-control vx" placeholder="x"></div>
        <div class="col"><input type="number" class="form-control vy" placeholder="y"></div>
        <div class="col"><input type="number" class="form-control vz" placeholder="z (optional)"></div>
      </div>

      <h5>Vector 2</h5>
      <div class="row mb-3 vector-row">
        <div class="col"><input type="number" class="form-control vx" placeholder="x"></div>
        <div class="col"><input type="number" class="form-control vy" placeholder="y"></div>
        <div class="col"><input type="number" class="form-control vz" placeholder="z (optional)"></div>
        <div class="col-auto d-flex align-items-center">
          <button type="button" class="btn btn-sm btn-danger" onclick="removeVector(this)">✖</button>
        </div>
      </div>
    </div>

    <!-- Add Vector Button -->
    <button type="button" class="btn btn-outline-success mb-3" onclick="addVector()">➕ Add Another Vector</button>

    <!-- Operations -->
    <div class="mb-3">
      <select id="operation" class="form-select">
        <option value="add">Addition (Resultant)</option>
        <option value="subtract">Subtraction (A - B)</option>
        <option value="magnitudeAll">Magnitude of Each Vector</option>
        <option value="dot">Dot Product (A · B)</option>
        <option value="cross">Cross Product (A × B)</option>
        <option value="unit">Unit Vector</option>
        <option value="angle">Angle Between A and B</option>
      </select>
    </div>

    <!-- Methods of Solving -->
    <div class="mb-3">
      <select id="method" class="form-select">
        <option value="component">Component Method</option>
        <option value="graphical">Graphical Method</option>
        <option value="parallelogram">Parallelogram Law</option>
        <option value="triangle">Triangle Law</option>
      </select>
    </div>

    <!-- Calculate Button -->
    <button class="btn btn-primary w-100" onclick="calculate()">Calculate</button>

    <!-- Result -->
    <div class="alert alert-info mt-3" id="result">Result: </div>
    <div class="alert alert-secondary mt-3" id="methodExplain">Method: </div>

    <!-- Vector Drawing Canvas -->
    <canvas id="vectorCanvas" width="500" height="500" class="mt-4 border rounded"></canvas>
  </div>
</div>

<script>
let vectorCount = 2;

function addVector() {
  vectorCount++;
  let container = document.getElementById("vectorInputs");
  let html = `
    <h5>Vector ${vectorCount}</h5>
    <div class="row mb-3 vector-row">
      <div class="col"><input type="number" class="form-control vx" placeholder="x"></div>
      <div class="col"><input type="number" class="form-control vy" placeholder="y"></div>
      <div class="col"><input type="number" class="form-control vz" placeholder="z (optional)"></div>
      <div class="col-auto d-flex align-items-center">
        <button type="button" class="btn btn-sm btn-danger" onclick="removeVector(this)">✖</button>
      </div>
    </div>
  `;
  container.insertAdjacentHTML("beforeend", html);
}

function removeVector(button) {
  let row = button.closest(".vector-row");
  let heading = row.previousElementSibling;
  if (heading && heading.tagName === "H5") heading.remove();
  row.remove();
}

function getRandomColor() {
  let letters = "0123456789ABCDEF";
  let color = "#";
  for (let i = 0; i < 6; i++) color += letters[Math.floor(Math.random() * 16)];
  return color;
}

function typeWriterEffect(element, text, speed = 40) {
  element.innerHTML = "";
  let i = 0;
  function typing() {
    if (i < text.length) {
      element.innerHTML += text.charAt(i);
      i++;
      setTimeout(typing, speed);
    }
  }
  typing();
}

function drawVector(ctx, x, y, dx, dy, color, label="") {
  let progress = 0, steps = 40;
  let magnitude = Math.sqrt(dx**2 + dy**2).toFixed(2);
  let angle = Math.atan2(dy, dx) * (180/Math.PI);
  angle = angle.toFixed(2);

  function animate() {
    progress++;
    let px = dx * (progress/steps);
    let py = dy * (progress/steps);

    ctx.beginPath();
    ctx.moveTo(x, y);
    ctx.lineTo(x + px, y - py); 
    ctx.strokeStyle = color;
    ctx.lineWidth = 2;
    ctx.stroke();

    if(progress === steps) {
      ctx.fillStyle = color;
      ctx.font = "12px Arial";
      ctx.fillText(`${label} (${dx}, ${dy})`, x + dx + 5, y - dy - 5);
      ctx.fillText(`|v|=${magnitude}`, x + dx/2, y - dy/2);
      ctx.fillText(`${angle}°`, x + dx/2 + 20, y - dy/2 - 20);
    }
    if(progress < steps) requestAnimationFrame(animate);
  }
  animate();
}

function drawProjection(ctx, x, y, dx, dy) {
  ctx.beginPath();
  ctx.setLineDash([5,5]);
  ctx.moveTo(x, y);
  ctx.lineTo(x+dx, y);
  ctx.lineTo(x+dx, y - dy);
  ctx.strokeStyle = "#999";
  ctx.stroke();
  ctx.setLineDash([]);
}

function drawGrid(ctx, canvas) {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  let originX = canvas.width / 2, originY = canvas.height / 2;
  let spacing = 20, maxUnits = 100;

  ctx.strokeStyle = "#eee"; ctx.lineWidth = 1;
  for (let x = 0; x <= canvas.width; x += spacing) {
    ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, canvas.height); ctx.stroke();
  }
  for (let y = 0; y <= canvas.height; y += spacing) {
    ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(canvas.width, y); ctx.stroke();
  }

  ctx.strokeStyle = "black"; ctx.lineWidth = 2;
  ctx.beginPath();
  ctx.moveTo(originX, 0); ctx.lineTo(originX, canvas.height);
  ctx.moveTo(0, originY); ctx.lineTo(canvas.width, originY);
  ctx.stroke();

  ctx.fillStyle = "black"; ctx.font = "12px Arial";
  for (let i = -maxUnits; i <= maxUnits; i += 10) {
    if (i !== 0) {
      ctx.fillText(i, originX + (i/10)*spacing - 5, originY + 15);
      ctx.fillText(i, originX - 25, originY - (i/10)*spacing + 5);
    }
  }

  ctx.font = "bold 14px Arial"; ctx.fillStyle = "red";
  ctx.fillText("E", canvas.width - 20, originY - 5);
  ctx.fillText("W", 5, originY - 5);
  ctx.fillText("N", originX - 10, 15);
  ctx.fillText("S", originX - 10, canvas.height - 10);
}

window.onload = function() {
  let canvas = document.getElementById("vectorCanvas");
  let ctx = canvas.getContext("2d");
  drawGrid(ctx, canvas);
};

function calculate() {
  let resultDiv = document.getElementById("result");
  let methodDiv = document.getElementById("methodExplain");
  let canvas = document.getElementById("vectorCanvas");
  let ctx = canvas.getContext("2d");

  resultDiv.className = "alert alert-info mt-3";
  resultDiv.innerText = "🧮 Solving...";
  methodDiv.innerText = "Thinking of method...";

  setTimeout(() => {
    let vectors = [];
    document.querySelectorAll(".vector-row").forEach(row => {
      let x = parseFloat(row.querySelector(".vx").value) || 0;
      let y = parseFloat(row.querySelector(".vy").value) || 0;
      let z = parseFloat(row.querySelector(".vz").value) || 0;
      vectors.push({x,y,z});
    });

    let op = document.getElementById("operation").value;
    let method = document.getElementById("method").value;

    if ((method === "parallelogram" || method === "triangle") && vectors.length !== 2) {
      resultDiv.className = "alert alert-danger mt-3";
      resultDiv.innerText = "⚠️ Parallelogram and Triangle Law require exactly 2 vectors!";
      methodDiv.className = "alert alert-secondary mt-3";
      methodDiv.innerText = "Method: " + method.charAt(0).toUpperCase() + method.slice(1) + " Law";
      drawGrid(ctx, canvas);
      return;
    }

    let res = "";

    if(op === "add") {
      let rx = 0, ry = 0, rz = 0;
      vectors.forEach(v => { rx+=v.x; ry+=v.y; rz+=v.z; });
      res = `The resultant vector is (${rx}, ${ry}, ${rz}).`;
    } 
    else if(op === "subtract" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      let rx = v1.x - v2.x, ry = v1.y - v2.y, rz = v1.z - v2.z;
      res = `Subtracting Vector 2 from Vector 1 gives (${rx}, ${ry}, ${rz}).`;
    }
    else if(op === "magnitudeAll") {
      res = vectors.map((v,i) => {
        let mag = Math.sqrt(v.x**2 + v.y**2 + v.z**2).toFixed(3);
        return `|Vector ${i+1}| = ${mag}`;
      }).join(" | ");
    }
    else if(op === "dot" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      let dot = v1.x*v2.x + v1.y*v2.y + v1.z*v2.z;
      res = `The dot product of Vector 1 and Vector 2 is ${dot}.`;
    }
    else if(op === "cross" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      let cx = v1.y*v2.z - v1.z*v2.y;
      let cy = v1.z*v2.x - v1.x*v2.z;
      let cz = v1.x*v2.y - v1.y*v2.x;
      res = `The cross product is (${cx}, ${cy}, ${cz}).`;
    }
    else if(op === "unit" && vectors.length >= 1) {
      let v1 = vectors[0];
      let mag = Math.sqrt(v1.x**2 + v1.y**2 + v1.z**2);
      res = mag === 0 ? "Cannot find unit vector of a zero vector."
          : `The unit vector is (${(v1.x/mag).toFixed(3)}, ${(v1.y/mag).toFixed(3)}, ${(v1.z/mag).toFixed(3)}).`;
    }
    else if(op === "angle" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      let dot = v1.x*v2.x + v1.y*v2.y + v1.z*v2.z;
      let mag1 = Math.sqrt(v1.x**2 + v1.y**2 + v1.z**2);
      let mag2 = Math.sqrt(v2.x**2 + v2.y**2 + v2.z**2);
      if(mag1===0 || mag2===0) {
        res = "Cannot calculate angle with a zero vector.";
      } else {
        let cosTheta = dot / (mag1*mag2);
        let angle = Math.acos(Math.min(Math.max(cosTheta,-1),1)) * (180/Math.PI);
        res = `The angle between Vector 1 and Vector 2 is ${angle.toFixed(2)}°.`; 
      }
    } 
    else {
      res = "Please provide valid vectors for this operation.";
    }

    let explanation = "";
    if(method === "component") {
      explanation = "Component Method: Break vectors into x, y, (and z) components, then add/subtract them.";
    }
    else if(method === "graphical") {
      explanation = "Graphical Method: Draw vectors tip-to-tail and measure the resultant with scale.";
    }
    else if(method === "parallelogram") {
      explanation = "Parallelogram Law: Place vectors tail-to-tail, draw a parallelogram, and the diagonal is the resultant.";
    }
    else if(method === "triangle") {
      explanation = "Triangle Law: Place vectors tip-to-tail, and the closing side of the triangle gives the resultant.";
    }

    resultDiv.className = "alert alert-success mt-3";
    typeWriterEffect(resultDiv, "Result: " + res, 30);
    methodDiv.className = "alert alert-secondary mt-3";
    typeWriterEffect(methodDiv, "Method: " + explanation, 25);

    drawGrid(ctx, canvas);

    let originX = canvas.width/2, originY = canvas.height/2;

    if (method === "graphical") {
      let currentX = originX, currentY = originY;
      vectors.forEach((v,i) => {
        let color = getRandomColor();
        setTimeout(() => {
          drawVector(ctx, currentX, currentY, v.x, v.y, color, `V${i+1}`);
          currentX += v.x;
          currentY -= v.y;
        }, i*800);
      });
    }

    else if (method === "parallelogram" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      drawVector(ctx, originX, originY, v1.x, v1.y, "red", "V1");
      drawVector(ctx, originX, originY, v2.x, v2.y, "blue", "V2");

      setTimeout(() => {
        drawVector(ctx, originX+v1.x, originY-v1.y, v2.x, v2.y, "#888");
        drawVector(ctx, originX+v2.x, originY-v2.y, v1.x, v1.y, "#888");
      }, 800);

      setTimeout(() => {
        drawVector(ctx, originX, originY, v1.x+v2.x, v1.y+v2.y, "green", "R");
      }, 1600);
    }

    else if (method === "triangle" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      drawVector(ctx, originX, originY, v1.x, v1.y, "red", "V1");
      setTimeout(() => {
        drawVector(ctx, originX+v1.x, originY-v1.y, v2.x, v2.y, "blue", "V2");
      }, 800);
      setTimeout(() => {
        drawVector(ctx, originX, originY, v1.x+v2.x, v1.y+v2.y, "green", "R");
      }, 1600);
    }

    else if (method === "component") {
      vectors.forEach((v,i) => {
        let color = getRandomColor();
        setTimeout(() => {
          drawProjection(ctx, originX, originY, v.x, v.y);
          drawVector(ctx, originX, originY, v.x, v.y, color, `V${i+1}`);
        }, i*800);
      });
    }

  }, 700);
}
</script>
@endsection
