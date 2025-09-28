@extends('layouts.app')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #fafafa;
        min-height: 100vh;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #374151;
        line-height: 1.6;
    }

    .main-container {
        max-width: 95%;
        width: 100%;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 2rem;
        text-align: center;
        letter-spacing: -0.025em;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0;
        letter-spacing: -0.025em;
    }

    .vector-header .section-title {
        margin-bottom: 0;
    }

    .card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        padding: 2rem;
    }

    .main-layout {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 2.5rem;
        align-items: start;
        min-height: 80vh;
    }

    .graph-section {
        position: sticky;
        top: 2rem;
    }

    .calculator-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .canvas-container {
        display: flex;
        justify-content: center;
        align-items: center;
        background: #ffffff;
        border-radius: 8px;
        padding: 1rem;
        border: 1px solid #e5e7eb;
        position: relative;
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
        min-height: 400px;
    }

    #vectorCanvas {
        width: 100%;
        height: auto;
        max-width: 100%;
        max-height: 600px;
        min-height: 400px;
        border-radius: 4px;
        cursor: grab;
    }

    #vectorCanvas:active {
        cursor: grabbing;
    }

    /* Touch-friendly improvements */
    @media (hover: none) and (pointer: coarse) {
        .btn {
            min-height: 44px;
            min-width: 44px;
        }
        
        .form-control, .form-select {
            min-height: 44px;
        }
        
        #vectorCanvas {
            touch-action: none;
        }
    }

    .vector-input-group {
        background: #ffffff;
        border-radius: 8px;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        margin-bottom: 1rem;
        position: relative;
    }

    .vector-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .vector-delete-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: bold;
        line-height: 1;
        z-index: 10;
    }

    .vector-delete-btn:hover {
        transform: scale(1.1);
    }

    .equations-section {
        margin-top: 1.5rem;
    }

    .equation-content {
        font-family: 'Courier New', monospace;
        line-height: 1.8;
    }

    .equation {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 1rem;
        margin: 0.75rem 0;
        font-size: 0.95rem;
    }

    .equation-title {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-family: 'Inter', sans-serif;
    }

    .equation-formula {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 0.75rem;
        margin: 0.5rem 0;
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        color: #212529;
        text-align: center;
    }

    .equation-explanation {
        color: #6c757d;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        font-style: italic;
    }

    .vector-symbol {
        color: #dc3545;
        font-weight: bold;
    }

    .result-symbol {
        color: #28a745;
        font-weight: bold;
    }

    .operation-symbol {
        color: #007bff;
        font-weight: bold;
    }

    .resultant-properties {
        margin-top: 1.5rem;
    }

    .resultant-info {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .resultant-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(40, 167, 69, 0.2);
    }

    .resultant-item span {
        text-align: right;
        min-width: 120px;
    }

    .resultant-item:last-child {
        border-bottom: none;
    }

    .resultant-item strong {
        color: #155724;
        font-weight: 600;
    }

    .resultant-item span {
        color: #0f5132;
        font-weight: 500;
        font-family: 'Courier New', monospace;
    }

    .vector-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1rem;
        margin-top: 1rem;
    }

    .vector-row .col {
        display: flex;
        flex-direction: column;
    }

    .vector-row .col-auto {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-control {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        background: #ffffff;
        color: #374151;
    }

    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }

    .form-control::placeholder {
        color: #9ca3af;
    }

    .form-select {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        background: #ffffff;
        color: #374151;
    }

    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }

    .btn {
        border-radius: 6px;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        border: none;
        font-size: 0.875rem;
        margin: 0.25rem 0;
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
    }

    .btn-primary:hover {
        background: #2563eb;
    }

    .btn-success {
        background: #10b981;
        color: white;
    }

    .btn-success:hover {
        background: #059669;
    }

    .btn-outline-secondary {
        border: 1px solid #d1d5db;
        color: #6b7280;
        background: #ffffff;
    }

    .btn-outline-secondary:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .alert {
        border-radius: 6px;
        padding: 1rem;
        font-weight: 500;
        margin: 0.5rem 0;
    }

    .alert-success {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .alert-info {
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .alert-danger {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .alert-secondary {
        background: #f9fafb;
        color: #374151;
        border: 1px solid #e5e7eb;
    }

    .text-muted {
        color: #6b7280 !important;
        font-size: 0.875rem;
    }

    .small {
        font-size: 0.75rem;
    }


    /* Additional spacing utilities */
    .mb-4 { margin-bottom: 1.5rem !important; }
    .mb-3 { margin-bottom: 1rem !important; }
    .mb-2 { margin-bottom: 0.5rem !important; }
    .mt-4 { margin-top: 1.5rem !important; }
    .mt-3 { margin-top: 1rem !important; }
    .mt-2 { margin-top: 0.5rem !important; }
    .py-3 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
    .py-2 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }

    /* Responsive utilities */
    .d-flex-mobile {
        display: flex;
    }

    .flex-column-mobile {
        flex-direction: column;
    }

    .gap-mobile {
        gap: 0.5rem;
    }

    .text-center-mobile {
        text-align: center;
    }

    .w-100-mobile {
        width: 100%;
    }

    /* Form group spacing */
    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        color: #374151;
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
    }

    /* Responsive Design */
    
    /* Large tablets and small desktops */
    @media (max-width: 1024px) {
        .main-container {
            max-width: 98%;
            padding: 1rem;
        }
        
        .main-layout {
            gap: 1.5rem;
            grid-template-columns: 1fr 0.8fr;
        }
        
        .canvas-container {
            max-width: 100%;
            min-height: 350px;
        }
        
        #vectorCanvas {
            max-width: 100%;
            max-height: 500px;
            min-height: 350px;
        }
    }

    /* Tablets */
    @media (max-width: 768px) {
        .main-container {
            max-width: 98%;
            padding: 1rem;
        }
        
        .main-layout {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            min-height: auto;
        }

        .graph-section {
            position: static;
            order: 1;
        }

        .calculator-section {
            order: 2;
        }

        .vector-row {
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .vector-row .col:last-child {
            grid-column: 1 / -1;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .card {
            padding: 1.5rem;
        }

        .vector-input-group {
            padding: 1.25rem;
        }

        .vector-delete-btn {
            top: 0.75rem;
            right: 0.75rem;
            width: 28px;
            height: 28px;
            font-size: 1rem;
        }

        .resultant-info {
            gap: 0.5rem;
        }

        .resultant-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }

        .resultant-item span {
            text-align: left;
            min-width: auto;
            width: 100%;
        }

        .canvas-container {
            max-width: 100%;
            min-height: 300px;
        }
        
        #vectorCanvas {
            max-width: 100%;
            max-height: 400px;
            min-height: 300px;
        }
    }

    /* Mobile phones */
    @media (max-width: 640px) {
        .main-container {
            max-width: 98%;
            padding: 0.75rem;
        }
        
        .vector-row {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }

        .vector-row .col-auto {
            margin-top: 0.5rem;
        }

        .page-title {
            font-size: 1.25rem;
        }

        .card {
            padding: 1rem;
        }

        .vector-input-group {
            padding: 1rem;
        }

        .vector-delete-btn {
            top: 0.5rem;
            right: 0.5rem;
            width: 26px;
            height: 26px;
            font-size: 0.9rem;
        }

        .canvas-container {
            max-width: 100%;
            min-height: 250px;
            padding: 0.75rem;
        }
        
        #vectorCanvas {
            max-width: 100%;
            max-height: 350px;
            min-height: 250px;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            font-size: 0.8125rem;
        }

        .form-control, .form-select {
            padding: 0.625rem 0.875rem;
            font-size: 0.8125rem;
        }

        /* Mobile utility classes */
        .d-flex-mobile {
            display: flex !important;
        }

        .flex-column-mobile {
            flex-direction: column !important;
        }

        .gap-mobile {
            gap: 0.5rem !important;
        }

        .text-center-mobile {
            text-align: center !important;
        }

        .w-100-mobile {
            width: 100% !important;
        }
    }

    /* Small mobile phones */
    @media (max-width: 480px) {
        .main-container {
            max-width: 98%;
            padding: 0.5rem;
        }

        .page-title {
            font-size: 1.125rem;
        }

        .card {
            padding: 0.75rem;
        }

        .vector-input-group {
            padding: 0.75rem;
        }

        .vector-delete-btn {
            top: 0.25rem;
            right: 0.25rem;
            width: 24px;
            height: 24px;
            font-size: 0.8rem;
        }

        .canvas-container {
            max-width: 100%;
            min-height: 200px;
            padding: 0.5rem;
        }
        
        #vectorCanvas {
            max-width: 100%;
            max-height: 300px;
            min-height: 200px;
        }

        .section-title {
            font-size: 1rem;
        }
    }

    /* Extra small devices */
    @media (max-width: 360px) {
        .main-container {
            max-width: 98%;
        }
        
        .canvas-container {
            max-width: 100%;
            min-height: 180px;
        }
        
        #vectorCanvas {
            max-width: 100%;
            max-height: 250px;
            min-height: 180px;
        }

        .btn {
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
        }
    }
</style>

<div class="main-layout">
  <!-- Left Side - Graph Section -->
  <div class="graph-section">
    <div class="card">
      <h2 class="page-title">Vector Visualization</h2>
      <div class="canvas-container">
        <canvas id="vectorCanvas" width="500" height="500"></canvas>
      </div>
      <div class="mt-3">
        <div class="d-flex justify-content-center gap-4 flex-wrap mb-3">
          <div class="d-flex align-items-center gap-2">
            <div style="width: 20px; height: 5px; background-color: #10b981;"></div>
            <small class="text-muted">Resultant Vector</small>
          </div>
        </div>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-outline-secondary btn-sm" onclick="resetZoom()">
            <i class="bi bi-arrow-clockwise"></i> Reset Zoom
          </button>
          <small class="text-muted align-self-center">Scroll to zoom • Drag to pan</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Side - Calculator Section -->
  <div class="calculator-section">
    <div class="card">
      <h1 class="page-title">Vector Calculator</h1>

      <!-- Vector Inputs Section -->
    <div id="vectorInputs">
        <div class="vector-input-group">
          <div class="vector-header">
            <h3 class="section-title">Vector 1</h3>
            <button type="button" class="btn btn-danger btn-sm vector-delete-btn" onclick="removeVector(this)" style="display: none;">×</button>
          </div>
          <div class="vector-row">
            <div class="col"><input type="number" class="form-control vx" placeholder="X"></div>
            <div class="col"><input type="number" class="form-control vy" placeholder="Y"></div>
            <div class="col"><input type="number" class="form-control vz" placeholder="Z (optional)"></div>
          </div>
        </div>

        <div class="vector-input-group">
          <div class="vector-header">
            <h3 class="section-title">Vector 2</h3>
            <button type="button" class="btn btn-outline-danger btn-lg vector-delete-btn"  style="display: flex; font-size: 30px; justify-content: center; align-items: center; padding: 0;" onclick="removeVector(this)">×</button>
          </div>
          <div class="vector-row">
            <div class="col"><input type="number" class="form-control vx" placeholder="X"></div>
            <div class="col"><input type="number" class="form-control vy" placeholder="Y"></div>
            <div class="col"><input type="number" class="form-control vz" placeholder="Z (optional)"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Vector Button -->
      <button type="button" class="btn btn-outline-success mb-4" onclick="addVector()">Add Another Vector</button>

      <!-- Operations Section -->
      <div class="operations-section">
        <div style="margin-bottom: 20px;">
          <h3 class="section-title">Operation</h3>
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

        <div>
          <h3 class="section-title">Method</h3>
      <select id="method" class="form-select">
        <option value="component">Component Method</option>
        <option value="graphical">Graphical Method</option>
        <option value="parallelogram">Parallelogram Law</option>
        <option value="triangle">Triangle Law</option>
      </select>
        </div>
    </div>

    <!-- Calculate Button -->
      <button class="btn btn-primary w-100 mb-4" onclick="calculate()">Calculate</button>

      <!-- Results -->
      <div class="alert alert-info" id="result">Result will appear here</div>
      <div class="alert alert-secondary" id="methodExplain">Method explanation will appear here</div>
      
      <!-- Resultant Vector Properties -->
      <div class="resultant-properties" id="resultantProperties" style="display: none;">
        <h3 class="section-title">Resultant Vector Properties</h3>
        <div class="alert alert-success">
          <div class="resultant-info">
            <div class="resultant-item">
              <strong>Magnitude:</strong> <span id="resultantMagnitude">-</span>
            </div>
            <div class="resultant-item">
              <strong>Direction (θ):</strong> <span id="resultantDirection">-</span>°
            </div>
            <div class="resultant-item">
              <strong>Components:</strong> <span id="resultantComponents">-</span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Equations Section -->
      <div class="equations-section">
        <h3 class="section-title">Mathematical Equations</h3>
        <div class="alert alert-light" id="equations">
          <div class="equation-content">
            <p class="text-muted">Equations will appear here when you perform calculations</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let vectorCount = 2;

// Zoom and pan variables
let zoomLevel = 1;
let panX = 0;
let panY = 0;
let isDragging = false;
let lastMouseX = 0;
let lastMouseY = 0;

// Zoom constraints
const MIN_ZOOM = 0.1;
const MAX_ZOOM = 5;
const ZOOM_SPEED = 0.1;

function addVector() {
  vectorCount++;
  let container = document.getElementById("vectorInputs");
  let html = `
    <div class="vector-input-group">
      <div class="vector-header">
        <h3 class="section-title">Vector ${vectorCount}</h3>
        <button type="button" class="btn btn-outline-danger btn-sm vector-delete-btn"  style="display: flex; font-size: 30px; justify-content: center; align-items: center; padding: 0;" onclick="removeVector(this)">×</button>
      </div>
      <div class="vector-row">
        <div class="col"><input type="number" class="form-control vx" placeholder="X"></div>
        <div class="col"><input type="number" class="form-control vy" placeholder="Y"></div>
        <div class="col"><input type="number" class="form-control vz" placeholder="Z (optional)"></div>
      </div>
    </div>
  `;
  container.insertAdjacentHTML("beforeend", html);
  
  // Show delete button for Vector 1 if there are now multiple vectors
  updateDeleteButtons();
}

function removeVector(button) {
  let vectorGroup = button.closest(".vector-input-group");
  vectorGroup.remove();
  
  // Update delete button visibility after removal
  updateDeleteButtons();
}

function updateDeleteButtons() {
  const vectorGroups = document.querySelectorAll(".vector-input-group");
  const deleteButtons = document.querySelectorAll(".vector-delete-btn");
  
  // Show delete buttons only if there are more than 2 vectors
  // (Vector 1 and Vector 2 are required minimum)
  if (vectorGroups.length > 2) {
    deleteButtons.forEach(btn => btn.style.display = "block");
  } else {
    // Hide delete button for Vector 1 (first vector)
    if (deleteButtons[0]) {
      deleteButtons[0].style.display = "none";
    }
    // Show delete button for Vector 2 and beyond
    for (let i = 1; i < deleteButtons.length; i++) {
      deleteButtons[i].style.display = "block";
    }
  }
}

function generateEquations(operation, vectors, result) {
  const equationsDiv = document.getElementById("equations");
  let equationsHTML = "";
  
  switch(operation) {
    case "add":
      equationsHTML = generateAdditionEquations(vectors, result);
      break;
    case "subtract":
      equationsHTML = generateSubtractionEquations(vectors, result);
      break;
    case "magnitudeAll":
      equationsHTML = generateMagnitudeEquations(vectors, result);
      break;
    case "dot":
      equationsHTML = generateDotProductEquations(vectors, result);
      break;
    case "cross":
      equationsHTML = generateCrossProductEquations(vectors, result);
      break;
    case "unit":
      equationsHTML = generateUnitVectorEquations(vectors, result);
      break;
    case "angle":
      equationsHTML = generateAngleEquations(vectors, result);
      break;
    default:
      equationsHTML = "<p class='text-muted'>No equations available for this operation.</p>";
  }
  
  equationsDiv.innerHTML = `<div class="equation-content">${equationsHTML}</div>`;
}

function displayResultantProperties(vectors, operation) {
  const resultantDiv = document.getElementById("resultantProperties");
  const magnitudeSpan = document.getElementById("resultantMagnitude");
  const directionSpan = document.getElementById("resultantDirection");
  const componentsSpan = document.getElementById("resultantComponents");
  
  // Only show for operations that produce a resultant vector
  if (operation === "add" || operation === "subtract") {
    let rx = 0, ry = 0, rz = 0;
    
    if (operation === "add") {
      vectors.forEach(v => { 
        rx += v.x; 
        ry += v.y; 
        rz += v.z; 
      });
    } else if (operation === "subtract" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      rx = v1.x - v2.x;
      ry = v1.y - v2.y;
      rz = v1.z - v2.z;
    }
    
    // Calculate magnitude
    const magnitude = Math.sqrt(rx**2 + ry**2 + rz**2);
    
    // Calculate direction (angle from positive x-axis)
    let direction = 0;
    if (magnitude > 0) {
      direction = Math.atan2(ry, rx) * (180 / Math.PI);
      // Normalize to 0-360 degrees
      if (direction < 0) direction += 360;
    }
    
    // Update display
    magnitudeSpan.textContent = magnitude.toFixed(3);
    directionSpan.textContent = direction.toFixed(1);
    componentsSpan.textContent = `(${rx.toFixed(3)}, ${ry.toFixed(3)}, ${rz.toFixed(3)})`;
    
    // Show the section
    resultantDiv.style.display = "block";
  } else {
    // Hide for other operations
    resultantDiv.style.display = "none";
  }
}

function generateAdditionEquations(vectors, result) {
  let html = `
    <div class="equation">
      <div class="equation-title">Vector Addition Formula</div>
      <div class="equation-formula">
        <span class="result-symbol">R</span> = <span class="vector-symbol">A</span> + <span class="vector-symbol">B</span> + <span class="vector-symbol">C</span> + ...
      </div>
      <div class="equation-explanation">
        This equation is used because vector addition follows the commutative and associative properties. 
        The resultant vector is the sum of all individual vectors, where each component is added separately.
      </div>
    </div>
    
    <div class="equation">
      <div class="equation-title">Component-wise Addition</div>
      <div class="equation-formula">
        R<sub>x</sub> = A<sub>x</sub> + B<sub>x</sub> + C<sub>x</sub> + ...<br>
        R<sub>y</sub> = A<sub>y</sub> + B<sub>y</sub> + C<sub>y</sub> + ...<br>
        R<sub>z</sub> = A<sub>z</sub> + B<sub>z</sub> + C<sub>z</sub> + ...
      </div>
      <div class="equation-explanation">
        This method is used because vectors can be broken down into their x, y, and z components, 
        and addition is performed component-wise to find the final resultant vector.
      </div>
    </div>
  `;
  
  if (result && result.magnitude) {
    html += `
      <div class="equation">
        <div class="equation-title">Resultant Magnitude</div>
        <div class="equation-formula">
          |<span class="result-symbol">R</span>| = √(R<sub>x</sub>² + R<sub>y</sub>² + R<sub>z</sub>²)
        </div>
        <div class="equation-explanation">
          The magnitude is calculated using the Pythagorean theorem in 3D space, 
          giving us the length of the resultant vector.
        </div>
      </div>
      
      <div class="equation">
        <div class="equation-title">Resultant Direction</div>
        <div class="equation-formula">
          θ = arctan(R<sub>y</sub>/R<sub>x</sub>) × (180°/π)
        </div>
        <div class="equation-explanation">
          The direction angle is measured from the positive x-axis counterclockwise. 
          This gives us the orientation of the resultant vector in the plane.
        </div>
      </div>
    `;
  }
  
  return html;
}

function generateSubtractionEquations(vectors, result) {
  let html = `
    <div class="equation">
      <div class="equation-title">Vector Subtraction Formula</div>
      <div class="equation-formula">
        <span class="result-symbol">R</span> = <span class="vector-symbol">A</span> - <span class="vector-symbol">B</span>
      </div>
      <div class="equation-explanation">
        Vector subtraction is equivalent to adding the negative of the second vector. 
        This is used to find the difference between two vectors or the relative position.
      </div>
    </div>
    
    <div class="equation">
      <div class="equation-title">Component-wise Subtraction</div>
      <div class="equation-formula">
        R<sub>x</sub> = A<sub>x</sub> - B<sub>x</sub><br>
        R<sub>y</sub> = A<sub>y</sub> - B<sub>y</sub><br>
        R<sub>z</sub> = A<sub>z</sub> - B<sub>z</sub>
      </div>
      <div class="equation-explanation">
        Subtraction is performed component-wise, where each component of vector B 
        is subtracted from the corresponding component of vector A.
      </div>
    </div>
  `;
  
  if (result && result.magnitude) {
    html += `
      <div class="equation">
        <div class="equation-title">Resultant Magnitude</div>
        <div class="equation-formula">
          |<span class="result-symbol">R</span>| = √(R<sub>x</sub>² + R<sub>y</sub>² + R<sub>z</sub>²)
        </div>
        <div class="equation-explanation">
          The magnitude of the difference vector represents the distance between the endpoints 
          of the original vectors.
        </div>
      </div>
      
      <div class="equation">
        <div class="equation-title">Resultant Direction</div>
        <div class="equation-formula">
          θ = arctan(R<sub>y</sub>/R<sub>x</sub>) × (180°/π)
        </div>
        <div class="equation-explanation">
          The direction angle shows the orientation of the difference vector, 
          indicating the direction from vector B to vector A.
        </div>
      </div>
    `;
  }
  
  return html;
}

function generateMagnitudeEquations(vectors, result) {
  let html = `
    <div class="equation">
      <div class="equation-title">Vector Magnitude Formula</div>
      <div class="equation-formula">
        |<span class="vector-symbol">V</span>| = √(V<sub>x</sub>² + V<sub>y</sub>² + V<sub>z</sub>²)
      </div>
      <div class="equation-explanation">
        This is the 3D extension of the Pythagorean theorem. It calculates the length 
        or magnitude of a vector from its components, representing the distance from origin to the point.
      </div>
    </div>
  `;
  
  vectors.forEach((vector, index) => {
    if (vector.x !== 0 || vector.y !== 0 || vector.z !== 0) {
      html += `
        <div class="equation">
          <div class="equation-title">Vector ${index + 1} Magnitude</div>
          <div class="equation-formula">
            |<span class="vector-symbol">V${index + 1}</span>| = √(${vector.x}² + ${vector.y}² + ${vector.z}²)
          </div>
          <div class="equation-explanation">
            This calculates the magnitude of Vector ${index + 1} using its specific components.
          </div>
        </div>
      `;
    }
  });
  
  return html;
}

function generateDotProductEquations(vectors, result) {
  return `
    <div class="equation">
      <div class="equation-title">Dot Product Formula</div>
      <div class="equation-formula">
        <span class="vector-symbol">A</span> · <span class="vector-symbol">B</span> = A<sub>x</sub>B<sub>x</sub> + A<sub>y</sub>B<sub>y</sub> + A<sub>z</sub>B<sub>z</sub>
      </div>
      <div class="equation-explanation">
        The dot product is used to find the scalar product of two vectors. It measures how much 
        one vector extends in the direction of another, useful for projections and angle calculations.
      </div>
    </div>
    
    <div class="equation">
      <div class="equation-title">Alternative Dot Product Formula</div>
      <div class="equation-formula">
        <span class="vector-symbol">A</span> · <span class="vector-symbol">B</span> = |<span class="vector-symbol">A</span>||<span class="vector-symbol">B</span>|cos(θ)
      </div>
      <div class="equation-explanation">
        This formula relates the dot product to the magnitudes of the vectors and the cosine 
        of the angle between them, making it useful for finding angles between vectors.
      </div>
    </div>
  `;
}

function generateCrossProductEquations(vectors, result) {
  return `
    <div class="equation">
      <div class="equation-title">Cross Product Formula</div>
      <div class="equation-formula">
        <span class="vector-symbol">A</span> × <span class="vector-symbol">B</span> = (A<sub>y</sub>B<sub>z</sub> - A<sub>z</sub>B<sub>y</sub>)î + (A<sub>z</sub>B<sub>x</sub> - A<sub>x</sub>B<sub>z</sub>)ĵ + (A<sub>x</sub>B<sub>y</sub> - A<sub>y</sub>B<sub>x</sub>)k̂
      </div>
      <div class="equation-explanation">
        The cross product produces a vector perpendicular to both input vectors. It's used to find 
        normal vectors, calculate areas, and determine rotational effects in physics.
      </div>
    </div>
    
    <div class="equation">
      <div class="equation-title">Cross Product Magnitude</div>
      <div class="equation-formula">
        |<span class="vector-symbol">A</span> × <span class="vector-symbol">B</span>| = |<span class="vector-symbol">A</span>||<span class="vector-symbol">B</span>|sin(θ)
      </div>
      <div class="equation-explanation">
        The magnitude of the cross product equals the area of the parallelogram formed by the two vectors, 
        making it useful for calculating areas and determining perpendicularity.
      </div>
    </div>
  `;
}

function generateUnitVectorEquations(vectors, result) {
  return `
    <div class="equation">
      <div class="equation-title">Unit Vector Formula</div>
      <div class="equation-formula">
        û = <span class="vector-symbol">V</span> / |<span class="vector-symbol">V</span>|
      </div>
      <div class="equation-explanation">
        A unit vector has a magnitude of 1 and points in the same direction as the original vector. 
        It's used to represent direction without magnitude, essential in physics and computer graphics.
      </div>
    </div>
    
    <div class="equation">
      <div class="equation-title">Component Form</div>
      <div class="equation-formula">
        û = (V<sub>x</sub>/|V|)î + (V<sub>y</sub>/|V|)ĵ + (V<sub>z</sub>/|V|)k̂
      </div>
      <div class="equation-explanation">
        Each component of the unit vector is the original component divided by the vector's magnitude, 
        ensuring the result has unit length while preserving direction.
      </div>
    </div>
  `;
}

function generateAngleEquations(vectors, result) {
  return `
    <div class="equation">
      <div class="equation-title">Angle Between Vectors</div>
      <div class="equation-formula">
        cos(θ) = (<span class="vector-symbol">A</span> · <span class="vector-symbol">B</span>) / (|<span class="vector-symbol">A</span>||<span class="vector-symbol">B</span>|)
      </div>
      <div class="equation-explanation">
        This formula uses the dot product to find the angle between two vectors. It's derived from 
        the geometric interpretation of the dot product and is fundamental in vector analysis.
      </div>
    </div>
    
    <div class="equation">
      <div class="equation-title">Angle Calculation Steps</div>
      <div class="equation-formula">
        1. Calculate dot product: A · B<br>
        2. Calculate magnitudes: |A| and |B|<br>
        3. Find cos(θ) = (A · B) / (|A||B|)<br>
        4. θ = arccos(cos(θ))
      </div>
      <div class="equation-explanation">
        This step-by-step process breaks down the angle calculation into manageable parts, 
        making it easier to understand and implement in calculations.
      </div>
    </div>
  `;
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

function drawVector(ctx, x, y, dx, dy, color, label="", showDetails=true) {
  let progress = 0, steps = 30;
  let magnitude = Math.sqrt(dx**2 + dy**2);
  let angle = Math.atan2(dy, dx) * (180/Math.PI);
  
  // Format numbers properly
  let magnitudeStr = magnitude < 0.01 ? magnitude.toExponential(2) : magnitude.toFixed(2);
  let angleStr = angle.toFixed(1);

  function animate() {
    progress++;
    let px = dx * (progress/steps);
    let py = dy * (progress/steps);

    ctx.beginPath();
    ctx.moveTo(x, y);
    ctx.lineTo(x + px, y - py); 
    ctx.strokeStyle = color;
    
    // Make resultant vector thicker and more prominent
    if (label === "Resultant") {
      ctx.lineWidth = 5 / zoomLevel; // Adjust line width for zoom
      ctx.setLineDash([0, 0]); // Solid line for resultant
    } else {
      ctx.lineWidth = 3 / zoomLevel; // Adjust line width for zoom
    }
    ctx.stroke();

    // Draw arrowhead
    if (progress === steps) {
      let arrowAngle = Math.atan2(-py, px);
      let arrowLength = (label === "Resultant" ? 20 : 15) / zoomLevel; // Adjust arrow size for zoom
      let arrowAngleRad = Math.PI / 6;
      
      ctx.beginPath();
      ctx.moveTo(x + px, y - py);
      ctx.lineTo(x + px - arrowLength * Math.cos(arrowAngle - arrowAngleRad), y - py + arrowLength * Math.sin(arrowAngle - arrowAngleRad));
      ctx.moveTo(x + px, y - py);
      ctx.lineTo(x + px - arrowLength * Math.cos(arrowAngle + arrowAngleRad), y - py + arrowLength * Math.sin(arrowAngle + arrowAngleRad));
      ctx.strokeStyle = color;
      ctx.lineWidth = label === "Resultant" ? 5 / zoomLevel : 3 / zoomLevel; // Adjust line width for zoom
      ctx.stroke();

      if (showDetails) {
      ctx.fillStyle = color;
        ctx.font = label === "Resultant" ? `bold ${14 / zoomLevel}px Inter` : `bold ${12 / zoomLevel}px Inter`; // Adjust font size for zoom
        ctx.textAlign = "center";
        
        // Vector label with better spacing
        if (label) {
          let labelOffset = (label === "Resultant" ? 25 : 20) / zoomLevel;
          ctx.fillText(label, x + px/2, y - py/2 - labelOffset);
        }
        
        // Magnitude
        ctx.font = label === "Resultant" ? `bold ${11 / zoomLevel}px Inter` : `${10 / zoomLevel}px Inter`; // Adjust font size for zoom
        let magnitudeOffset = (label === "Resultant" ? 15 : 12) / zoomLevel;
        ctx.fillText(`|v| = ${magnitudeStr}`, x + px/2, y - py/2 + magnitudeOffset);
        
        // Angle
        let angleOffset = (label === "Resultant" ? 30 : 25) / zoomLevel;
        ctx.fillText(`${angleStr}°`, x + px/2, y - py/2 + angleOffset);
        
        ctx.textAlign = "left";
      }
    }
    if(progress < steps) requestAnimationFrame(animate);
  }
  animate();
}

function drawVectorScaled(ctx, x, y, dx, dy, color, label="", showDetails=true, scale) {
  const canvas = ctx.canvas;
  let progress = 0, steps = 30;
  let magnitude = Math.sqrt(dx**2 + dy**2);
  let angle = Math.atan2(dy, dx) * (180/Math.PI);
  
  // Format numbers properly
  let magnitudeStr = magnitude < 0.01 ? magnitude.toExponential(2) : magnitude.toFixed(2);
  let angleStr = angle.toFixed(1);

  function animate() {
    progress++;
    let px = dx * (progress/steps);
    let py = dy * (progress/steps);

    // Convert world coordinates to screen coordinates
    const startScreen = worldToScreen(x, y, canvas, scale);
    const endScreen = worldToScreen(x + px, y + py, canvas, scale);

    ctx.beginPath();
    ctx.moveTo(startScreen.x, startScreen.y);
    ctx.lineTo(endScreen.x, endScreen.y); 
    ctx.strokeStyle = color;
    
    // Make resultant vector thicker and more prominent
    if (label === "Resultant") {
      ctx.lineWidth = 3; // Fixed line width
      ctx.setLineDash([0, 0]); // Solid line for resultant
    } else {
      ctx.lineWidth = 2; // Fixed line width
    }
    ctx.stroke();

    // Draw arrowhead
    if (progress === steps) {
      let arrowAngle = Math.atan2(endScreen.y - startScreen.y, endScreen.x - startScreen.x);
      let arrowLength = label === "Resultant" ? 15 : 12; // Fixed arrow size
      let arrowAngleRad = Math.PI / 6;
      
      ctx.beginPath();
      ctx.moveTo(endScreen.x, endScreen.y);
      ctx.lineTo(endScreen.x - arrowLength * Math.cos(arrowAngle - arrowAngleRad), endScreen.y - arrowLength * Math.sin(arrowAngle - arrowAngleRad));
      ctx.moveTo(endScreen.x, endScreen.y);
      ctx.lineTo(endScreen.x - arrowLength * Math.cos(arrowAngle + arrowAngleRad), endScreen.y - arrowLength * Math.sin(arrowAngle + arrowAngleRad));
      ctx.strokeStyle = color;
      ctx.lineWidth = label === "Resultant" ? 3 : 2; // Fixed line width
      ctx.stroke();

      if (showDetails) {
        ctx.fillStyle = color;
        ctx.font = label === "Resultant" ? "bold 12px Inter" : "bold 10px Inter"; // Fixed font size
        ctx.textAlign = "center";
        
        // Calculate label position
        const labelX = (startScreen.x + endScreen.x) / 2;
        const labelY = (startScreen.y + endScreen.y) / 2;
        
        // Vector label with better spacing
        if (label) {
          let labelOffset = label === "Resultant" ? 20 : 15;
          ctx.fillText(label, labelX, labelY - labelOffset);
        }
        
        // Magnitude
        ctx.font = label === "Resultant" ? "bold 10px Inter" : "9px Inter"; // Fixed font size
        let magnitudeOffset = label === "Resultant" ? 10 : 8;
        ctx.fillText(`|v| = ${magnitudeStr}`, labelX, labelY + magnitudeOffset);
        
        // Angle
        let angleOffset = label === "Resultant" ? 25 : 20;
        ctx.fillText(`${angleStr}°`, labelX, labelY + angleOffset);
        
        ctx.textAlign = "left";
      }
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
  ctx.lineWidth = 1 / zoomLevel; // Adjust line width for zoom
  ctx.stroke();
  ctx.setLineDash([]);
}

function drawProjectionScaled(ctx, x, y, dx, dy, scale) {
  const canvas = ctx.canvas;
  
  // Convert world coordinates to screen coordinates
  const startScreen = worldToScreen(x, y, canvas, scale);
  const endXScreen = worldToScreen(x + dx, y, canvas, scale);
  const endYScreen = worldToScreen(x + dx, y + dy, canvas, scale);
  
  ctx.beginPath();
  ctx.setLineDash([5,5]);
  ctx.moveTo(startScreen.x, startScreen.y);
  ctx.lineTo(endXScreen.x, endXScreen.y);
  ctx.lineTo(endYScreen.x, endYScreen.y);
  ctx.strokeStyle = "#999";
  ctx.lineWidth = 1; // Fixed line width
  ctx.stroke();
  ctx.setLineDash([]);
}

function calculateDynamicScale(vectors) {
  if (vectors.length === 0) return { scale: 20, maxX: 20, maxY: 20, minX: -20, minY: -20 };
  
  let maxX = 0, maxY = 0, minX = 0, minY = 0;
  
  // Find the range of all vectors
  vectors.forEach(v => {
    maxX = Math.max(maxX, v.x);
    maxY = Math.max(maxY, v.y);
    minX = Math.min(minX, v.x);
    minY = Math.min(minY, v.y);
  });
  
  // Add extra allowance of 2 units to both X and Y axes
  let extraAllowance = 2;
  maxX += extraAllowance;
  maxY += extraAllowance;
  minX -= extraAllowance;
  minY -= extraAllowance;
  
  // Add additional padding (20% extra space) for better visualization
  let paddingX = Math.max((maxX - minX) * 0.2, 2);
  let paddingY = Math.max((maxY - minY) * 0.2, 2);
  
  maxX += paddingX;
  maxY += paddingY;
  minX -= paddingX;
  minY -= paddingY;
  
  // Calculate scale based on canvas size
  let canvasWidth = 500;
  let canvasHeight = 500;
  let scaleX = (canvasWidth * 0.8) / (maxX - minX);
  let scaleY = (canvasHeight * 0.8) / (maxY - minY);
  let scale = Math.min(scaleX, scaleY, 50); // Cap at 50 for very small vectors
  
  return { scale, maxX, maxY, minX, minY };
}

// Coordinate transformation functions
function worldToScreen(worldX, worldY, canvas, scale) {
  const centerX = canvas.width / 2;
  const centerY = canvas.height / 2;
  return {
    x: centerX + (worldX * scale * zoomLevel) + panX,
    y: centerY - (worldY * scale * zoomLevel) + panY
  };
}

function screenToWorld(screenX, screenY, canvas, scale) {
  const centerX = canvas.width / 2;
  const centerY = canvas.height / 2;
  return {
    x: (screenX - centerX - panX) / (scale * zoomLevel),
    y: (centerY - screenY + panY) / (scale * zoomLevel)
  };
}

// Improved zoom and pan functions
function handleZoom(event) {
  event.preventDefault();
  
  const canvas = document.getElementById("vectorCanvas");
  const rect = canvas.getBoundingClientRect();
  const mouseX = event.clientX - rect.left;
  const mouseY = event.clientY - rect.top;
  
  // Get current scale for coordinate transformation
  let vectors = [];
  document.querySelectorAll(".vector-input-group").forEach(group => {
    let x = parseFloat(group.querySelector(".vx").value) || 0;
    let y = parseFloat(group.querySelector(".vy").value) || 0;
    let z = parseFloat(group.querySelector(".vz").value) || 0;
    vectors.push({x, y, z});
  });
  let { scale } = calculateDynamicScale(vectors);
  
  // Get the world coordinates of the mouse position before zoom
  const worldPos = screenToWorld(mouseX, mouseY, canvas, scale);
  
  // Calculate zoom factor
  const delta = event.deltaY > 0 ? 1 - ZOOM_SPEED : 1 + ZOOM_SPEED;
  const newZoom = Math.max(MIN_ZOOM, Math.min(MAX_ZOOM, zoomLevel * delta));
  
  if (newZoom !== zoomLevel) {
    // Update zoom level
    zoomLevel = newZoom;
    
    // Adjust pan to keep the world point under the mouse
    const newScreenPos = worldToScreen(worldPos.x, worldPos.y, canvas, scale);
    panX += mouseX - newScreenPos.x;
    panY += mouseY - newScreenPos.y;
    
    updateVectorDisplay();
  }
}

function handleMouseDown(event) {
  isDragging = true;
  lastMouseX = event.clientX;
  lastMouseY = event.clientY;
  event.preventDefault();
}

function handleMouseMove(event) {
  if (!isDragging) return;
  
  const deltaX = event.clientX - lastMouseX;
  const deltaY = event.clientY - lastMouseY;
  
  panX += deltaX;
  panY += deltaY;
  
  lastMouseX = event.clientX;
  lastMouseY = event.clientY;
  
  updateVectorDisplay();
}

function handleMouseUp() {
  isDragging = false;
}

function resetZoom() {
  zoomLevel = 1;
  panX = 0;
  panY = 0;
  updateVectorDisplay();
}

function drawGrid(ctx, canvas, vectors = []) {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  
  let { scale, maxX, maxY, minX, minY } = calculateDynamicScale(vectors);
  
  // Add extra allowance for better visibility
  let extraAllowance = 2;
  maxX += extraAllowance;
  maxY += extraAllowance;
  minX -= extraAllowance;
  minY -= extraAllowance;
  
  let maxUnits = Math.max(Math.ceil(maxX), Math.ceil(maxY), Math.ceil(Math.abs(minX)), Math.ceil(Math.abs(minY)));
  
  // Draw grid lines
  ctx.strokeStyle = "#f0f0f0"; 
  ctx.lineWidth = 1;
  
  // Vertical grid lines
  for (let i = -maxUnits; i <= maxUnits; i += 1) {
    let worldX = i;
    let screenPos = worldToScreen(worldX, 0, canvas, scale);
    if (screenPos.x >= 0 && screenPos.x <= canvas.width) {
      ctx.beginPath(); 
      ctx.moveTo(screenPos.x, 0); 
      ctx.lineTo(screenPos.x, canvas.height); 
      ctx.stroke();
    }
  }
  
  // Horizontal grid lines
  for (let i = -maxUnits; i <= maxUnits; i += 1) {
    let worldY = i;
    let screenPos = worldToScreen(0, worldY, canvas, scale);
    if (screenPos.y >= 0 && screenPos.y <= canvas.height) {
      ctx.beginPath(); 
      ctx.moveTo(0, screenPos.y); 
      ctx.lineTo(canvas.width, screenPos.y); 
      ctx.stroke();
    }
  }

  // Draw axes
  ctx.strokeStyle = "#333"; 
  ctx.lineWidth = 2;
  
  // X-axis
  let originScreen = worldToScreen(0, 0, canvas, scale);
  ctx.beginPath();
  ctx.moveTo(0, originScreen.y); 
  ctx.lineTo(canvas.width, originScreen.y);
  ctx.stroke();

  // Y-axis
  ctx.beginPath();
  ctx.moveTo(originScreen.x, 0); 
  ctx.lineTo(originScreen.x, canvas.height);
  ctx.stroke();

  // Draw axis labels
  ctx.fillStyle = "#666"; 
  ctx.font = "11px Inter";
  ctx.textAlign = "center";
  
  // Calculate label step based on the range and zoom
  let labelStep = Math.max(1, Math.ceil(maxUnits / Math.max(5, 10 / zoomLevel)));
  
  // X-axis labels
  for (let i = -maxUnits; i <= maxUnits; i += labelStep) {
    if (i !== 0) {
      let worldX = i;
      let screenPos = worldToScreen(worldX, 0, canvas, scale);
      if (screenPos.x >= 0 && screenPos.x <= canvas.width) {
        ctx.fillText(i.toString(), screenPos.x, screenPos.y + 20);
      }
    }
  }
  
  // Y-axis labels
  for (let i = -maxUnits; i <= maxUnits; i += labelStep) {
    if (i !== 0) {
      let worldY = i;
      let screenPos = worldToScreen(0, worldY, canvas, scale);
      if (screenPos.y >= 0 && screenPos.y <= canvas.height) {
        ctx.fillText(i.toString(), screenPos.x - 20, screenPos.y + 4);
      }
    }
  }
  
  // Draw axis arrows and labels
  ctx.fillStyle = "#333";
  ctx.font = "bold 14px Inter";
  
  // X-axis arrow (East)
  ctx.beginPath();
  ctx.moveTo(canvas.width - 15, originScreen.y - 5);
  ctx.lineTo(canvas.width - 5, originScreen.y);
  ctx.lineTo(canvas.width - 15, originScreen.y + 5);
  ctx.fill();
  ctx.fillText("E", canvas.width - 20, originScreen.y - 10);
  
  // X-axis arrow (West)
  ctx.beginPath();
  ctx.moveTo(15, originScreen.y - 5);
  ctx.lineTo(5, originScreen.y);
  ctx.lineTo(15, originScreen.y + 5);
  ctx.fill();
  ctx.fillText("W", 20, originScreen.y - 10);
  
  // Y-axis arrow (North)
  ctx.beginPath();
  ctx.moveTo(originScreen.x - 5, 15);
  ctx.lineTo(originScreen.x, 5);
  ctx.lineTo(originScreen.x + 5, 15);
  ctx.fill();
  ctx.fillText("N", originScreen.x - 10, 20);
  
  // Y-axis arrow (South)
  ctx.beginPath();
  ctx.moveTo(originScreen.x - 5, canvas.height - 15);
  ctx.lineTo(originScreen.x, canvas.height - 5);
  ctx.lineTo(originScreen.x + 5, canvas.height - 15);
  ctx.fill();
  ctx.fillText("S", originScreen.x - 10, canvas.height - 10);
  
  ctx.textAlign = "left";
  
  return { scale, maxX, maxY, minX, minY };
}

function updateVectorDisplay() {
  let canvas = document.getElementById("vectorCanvas");
  let ctx = canvas.getContext("2d");
  
  let vectors = [];
  document.querySelectorAll(".vector-input-group").forEach(group => {
    let x = parseFloat(group.querySelector(".vx").value) || 0;
    let y = parseFloat(group.querySelector(".vy").value) || 0;
    let z = parseFloat(group.querySelector(".vz").value) || 0;
    if (x !== 0 || y !== 0 || z !== 0) {
      vectors.push({x,y,z});
    }
  });
  
  // Calculate resultant vector and include it in scaling
  let allVectors = [...vectors];
  if (vectors.length > 1) {
    let rx = 0, ry = 0;
    vectors.forEach(v => { 
      rx += v.x; 
      ry += v.y; 
    });
    allVectors.push({x: rx, y: ry, z: 0}); // Add resultant to scaling calculation
  }
  
  // Draw grid with dynamic scaling including resultant
  let { scale } = drawGrid(ctx, canvas, allVectors);
  
  if (vectors.length > 0) {
    let method = document.getElementById("method").value;
    let colors = ["#ef4444", "#3b82f6", "#10b981", "#f59e0b", "#8b5cf6", "#06b6d4"];
    
    // Draw based on selected method
    if (method === "graphical") {
      // Draw individual vectors tip-to-tail
      let currentX = 0, currentY = 0;
      vectors.forEach((v, i) => {
        let color = colors[i % colors.length];
        drawVectorScaled(ctx, currentX, currentY, v.x, v.y, color, `V${i+1}`, true, scale);
        currentX += v.x;
        currentY += v.y;
      });
      
      // Draw resultant vector from origin to final position
      if (vectors.length > 1) {
        let rx = 0, ry = 0;
        vectors.forEach(v => { rx += v.x; ry += v.y; });
        drawVectorScaled(ctx, 0, 0, rx, ry, "#10b981", "Resultant", true, scale);
      }
    }
    else if (method === "parallelogram" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      
      drawVectorScaled(ctx, 0, 0, v1.x, v1.y, "#ef4444", "V1", true, scale);
      drawVectorScaled(ctx, 0, 0, v2.x, v2.y, "#3b82f6", "V2", true, scale);
      drawVectorScaled(ctx, v1.x, v1.y, v2.x, v2.y, "#888", "", false, scale);
      drawVectorScaled(ctx, v2.x, v2.y, v1.x, v1.y, "#888", "", false, scale);
      drawVectorScaled(ctx, 0, 0, v1.x + v2.x, v1.y + v2.y, "#10b981", "Resultant", true, scale);
    }
    else if (method === "triangle" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      
      drawVectorScaled(ctx, 0, 0, v1.x, v1.y, "#ef4444", "V1", true, scale);
      drawVectorScaled(ctx, v1.x, v1.y, v2.x, v2.y, "#3b82f6", "V2", true, scale);
      drawVectorScaled(ctx, 0, 0, v1.x + v2.x, v1.y + v2.y, "#10b981", "Resultant", true, scale);
    }
    else {
      // Default component method or other methods
      vectors.forEach((v, i) => {
        let color = colors[i % colors.length];
        drawProjectionScaled(ctx, 0, 0, v.x, v.y, scale);
        drawVectorScaled(ctx, 0, 0, v.x, v.y, color, `V${i+1}`, true, scale);
      });
      
      // Draw resultant vector if there are multiple vectors
      if (vectors.length > 1) {
        let rx = 0, ry = 0;
        vectors.forEach(v => { 
          rx += v.x; 
          ry += v.y; 
        });
        drawVectorScaled(ctx, 0, 0, rx, ry, "#10b981", "Resultant", true, scale);
      }
    }
  }
}

window.onload = function() {
  let canvas = document.getElementById("vectorCanvas");
  let ctx = canvas.getContext("2d");
  drawGrid(ctx, canvas, []);
  
  // Initialize delete button visibility
  updateDeleteButtons();
  
  // Add event listeners to input fields for real-time updates
  document.addEventListener('input', function(e) {
    if (e.target.classList.contains('vx') || e.target.classList.contains('vy') || e.target.classList.contains('vz')) {
      setTimeout(updateVectorDisplay, 100);
    }
  });
  
  // Add event listener for method changes
  document.getElementById("method").addEventListener("change", updateVectorDisplay);
  
  // Add zoom and pan event listeners to canvas
  canvas.addEventListener('wheel', handleZoom);
  canvas.addEventListener('mousedown', handleMouseDown);
  canvas.addEventListener('mousemove', handleMouseMove);
  canvas.addEventListener('mouseup', handleMouseUp);
  canvas.addEventListener('mouseleave', handleMouseUp); // Stop dragging when mouse leaves canvas
  
  // Prevent context menu on right click
  canvas.addEventListener('contextmenu', function(e) {
    e.preventDefault();
  });
};

function calculate() {
  let resultDiv = document.getElementById("result");
  let methodDiv = document.getElementById("methodExplain");
  let canvas = document.getElementById("vectorCanvas");
  let ctx = canvas.getContext("2d");

  resultDiv.className = "alert alert-info";
  resultDiv.innerText = "Calculating...";
  methodDiv.innerText = "Preparing method explanation...";

  setTimeout(() => {
    let vectors = [];
    document.querySelectorAll(".vector-input-group").forEach(group => {
      let x = parseFloat(group.querySelector(".vx").value) || 0;
      let y = parseFloat(group.querySelector(".vy").value) || 0;
      let z = parseFloat(group.querySelector(".vz").value) || 0;
      vectors.push({x,y,z});
    });

    let op = document.getElementById("operation").value;
    let method = document.getElementById("method").value;

    if ((method === "parallelogram" || method === "triangle") && vectors.length !== 2) {
      resultDiv.className = "alert alert-danger";
      resultDiv.innerText = "Parallelogram and Triangle Law require exactly 2 vectors!";
      methodDiv.className = "alert alert-secondary";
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

    resultDiv.className = "alert alert-success";
    typeWriterEffect(resultDiv, res, 30);
    methodDiv.className = "alert alert-secondary";
    typeWriterEffect(methodDiv, explanation, 25);

    // Calculate resultant vector and include it in scaling
    let allVectors = [...vectors];
    if (vectors.length > 1) {
      let rx = 0, ry = 0;
      vectors.forEach(v => { 
        rx += v.x; 
        ry += v.y; 
      });
      allVectors.push({x: rx, y: ry, z: 0}); // Add resultant to scaling calculation
    }
    
    // Draw grid with dynamic scaling including resultant
    let { scale } = drawGrid(ctx, canvas, allVectors);
    let originX = canvas.width/2, originY = canvas.height/2;

    if (method === "graphical") {
      let currentX = originX, currentY = originY;
      let colors = ["#ef4444", "#3b82f6", "#10b981", "#f59e0b", "#8b5cf6", "#06b6d4"];
      
      // Draw individual vectors tip-to-tail
      vectors.forEach((v,i) => {
        let color = colors[i % colors.length];
        setTimeout(() => {
          drawVectorScaled(ctx, currentX/scale, currentY/scale, v.x, v.y, color, `V${i+1}`, true, scale);
          currentX += v.x * scale;
          currentY -= v.y * scale;
        }, i*600);
      });
      
      // Draw resultant vector from origin to final position
      if (vectors.length > 1) {
        let rx = 0, ry = 0;
        vectors.forEach(v => { rx += v.x; ry += v.y; });
        setTimeout(() => {
          drawVectorScaled(ctx, 0, 0, rx, ry, "#10b981", "Resultant", true, scale);
        }, vectors.length * 600 + 300);
      }
    }

    else if (method === "parallelogram" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      
      drawVectorScaled(ctx, 0, 0, v1.x, v1.y, "#ef4444", "V1", true, scale);
      drawVectorScaled(ctx, 0, 0, v2.x, v2.y, "#3b82f6", "V2", true, scale);

      setTimeout(() => {
        drawVectorScaled(ctx, v1.x, v1.y, v2.x, v2.y, "#888", "", false, scale);
        drawVectorScaled(ctx, v2.x, v2.y, v1.x, v1.y, "#888", "", false, scale);
      }, 800);

      setTimeout(() => {
        drawVectorScaled(ctx, 0, 0, v1.x + v2.x, v1.y + v2.y, "#10b981", "Resultant", true, scale);
      }, 1600);
    }

    else if (method === "triangle" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      
      drawVectorScaled(ctx, 0, 0, v1.x, v1.y, "#ef4444", "V1", true, scale);
      setTimeout(() => {
        drawVectorScaled(ctx, v1.x, v1.y, v2.x, v2.y, "#3b82f6", "V2", true, scale);
      }, 800);
      setTimeout(() => {
        drawVectorScaled(ctx, 0, 0, v1.x + v2.x, v1.y + v2.y, "#10b981", "Resultant", true, scale);
      }, 1600);
    }

    else if (method === "component") {
      vectors.forEach((v,i) => {
        let color = getRandomColor();
        setTimeout(() => {
          drawProjectionScaled(ctx, 0, 0, v.x, v.y, scale);
          drawVectorScaled(ctx, 0, 0, v.x, v.y, color, `V${i+1}`, true, scale);
        }, i*600);
      });
    }

    // Display resultant vector properties
    displayResultantProperties(vectors, op);
    
    // Generate and display equations
    let resultData = null;
    if (op === "add") {
      let rx = 0, ry = 0, rz = 0;
      vectors.forEach(v => { rx+=v.x; ry+=v.y; rz+=v.z; });
      resultData = { magnitude: Math.sqrt(rx**2 + ry**2 + rz**2), x: rx, y: ry, z: rz };
    } else if (op === "subtract" && vectors.length >= 2) {
      let v1 = vectors[0], v2 = vectors[1];
      let rx = v1.x - v2.x, ry = v1.y - v2.y, rz = v1.z - v2.z;
      resultData = { magnitude: Math.sqrt(rx**2 + ry**2 + rz**2), x: rx, y: ry, z: rz };
    }
    
    generateEquations(op, vectors, resultData);

  }, 700);
}
</script>
@endsection
