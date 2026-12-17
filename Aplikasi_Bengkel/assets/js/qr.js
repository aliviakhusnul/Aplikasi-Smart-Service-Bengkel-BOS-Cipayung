/* ==========================================================================
   QR CODE MATRIX GENERATOR — BENGKEL BOS CIPAYUNG
   Menghasilkan SVG QR Code deterministik tajam untuk setiap barcode kendaraan
   ========================================================================== */

function generateDeterministicQR(payloadText, sizePx = 156) {
  const modules = 25;
  let hash = 2166136261;
  const str = String(payloadText || "BOS-0248");
  for (let i = 0; i < str.length; i++) {
    hash ^= str.charCodeAt(i);
    hash = Math.imul(hash, 16777619);
  }

  const grid = Array.from({ length: modules }, () => Array(modules).fill(false));

  function drawFinder(row, col) {
    for (let r = -1; r <= 7; r++) {
      for (let c = -1; c <= 7; c++) {
        const rr = row + r;
        const cc = col + c;
        if (rr < 0 || rr >= modules || cc < 0 || cc >= modules) continue;
        if (r === -1 || r === 7 || c === -1 || c === 7) {
          grid[rr][cc] = false;
        } else if (r === 0 || r === 6 || c === 0 || c === 6) {
          grid[rr][cc] = true;
        } else if (r >= 2 && r <= 4 && c >= 2 && c <= 4) {
          grid[rr][cc] = true;
        } else {
          grid[rr][cc] = false;
        }
      }
    }
  }

  drawFinder(0, 0);
  drawFinder(0, modules - 7);
  drawFinder(modules - 7, 0);

  // Timing patterns
  for (let i = 8; i < modules - 8; i++) {
    grid[6][i] = i % 2 === 0;
    grid[i][6] = i % 2 === 0;
  }

  // Deterministic data modules
  let seed = hash >>> 0;
  for (let r = 0; r < modules; r++) {
    for (let c = 0; c < modules; c++) {
      const inTopLeft = r < 8 && c < 8;
      const inTopRight = r < 8 && c >= modules - 8;
      const inBottomLeft = r >= modules - 8 && c < 8;
      const isTiming = r === 6 || c === 6;
      if (inTopLeft || inTopRight || inBottomLeft || isTiming) continue;

      seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0;
      grid[r][c] = ((seed >>> 16) & 1) === 1;
    }
  }

  let rects = "";
  for (let r = 0; r < modules; r++) {
    for (let c = 0; c < modules; c++) {
      if (grid[r][c]) {
        rects += `<rect x="${c}" y="${r}" width="1" height="1" fill="#102d46"/>`;
      }
    }
  }

  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${modules} ${modules}" width="${sizePx}" height="${sizePx}" shape-rendering="crispEdges" aria-label="QR Code ${str}">
    <rect width="${modules}" height="${modules}" fill="#ffffff"/>
    ${rects}
  </svg>`;
}
