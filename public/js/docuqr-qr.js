(function (global) {
  var EXP = new Array(512);
  var LOG = new Array(256);
  (function () {
    var x = 1;
    for (var i = 0; i < 255; i++) {
      EXP[i] = x;
      LOG[x] = i;
      x <<= 1;
      if (x & 0x100) x ^= 0x11d;
    }
    for (var j = 255; j < 512; j++) EXP[j] = EXP[j - 255];
  })();

  function mul(a, b) {
    if (!a || !b) return 0;
    return EXP[LOG[a] + LOG[b]];
  }

  function rsGenerator(degree) {
    var poly = [1];
    for (var i = 0; i < degree; i++) {
      var next = new Array(poly.length + 1).fill(0);
      for (var j = 0; j < poly.length; j++) {
        next[j] ^= poly[j];
        next[j + 1] ^= mul(poly[j], EXP[i]);
      }
      poly = next;
    }
    return poly;
  }

  function rsEncode(data, degree) {
    var gen = rsGenerator(degree);
    var ecc = new Array(degree).fill(0);
    for (var i = 0; i < data.length; i++) {
      var factor = data[i] ^ ecc[0];
      ecc.shift();
      ecc.push(0);
      if (!factor) continue;
      for (var j = 0; j < degree; j++) ecc[j] ^= mul(gen[j + 1], factor);
    }
    return ecc;
  }

  var VERSIONS = [
    null,
    { size: 21, align: [], blocks: [[1, 16, 10]] },
    { size: 25, align: [6, 18], blocks: [[1, 28, 16]] },
    { size: 29, align: [6, 22], blocks: [[1, 44, 26]] },
    { size: 33, align: [6, 26], blocks: [[2, 32, 18]] },
    { size: 37, align: [6, 30], blocks: [[2, 43, 24]] },
    { size: 41, align: [6, 34], blocks: [[4, 27, 16]] },
    { size: 45, align: [6, 22, 38], blocks: [[4, 31, 18]] },
    { size: 49, align: [6, 24, 42], blocks: [[2, 38, 22], [2, 39, 22]] },
    { size: 53, align: [6, 26, 46], blocks: [[3, 36, 22], [2, 37, 22]] },
    { size: 57, align: [6, 28, 50], blocks: [[4, 43, 26], [1, 44, 26]] }
  ];

  function dataCapacity(version) {
    var total = 0;
    VERSIONS[version].blocks.forEach(function (block) {
      total += block[0] * block[1];
    });
    return total;
  }

  function chooseVersion(byteLength) {
    for (var version = 1; version <= 10; version++) {
      var countBits = version < 10 ? 8 : 16;
      var needed = 4 + countBits + byteLength * 8 + 4;
      if (needed <= dataCapacity(version) * 8) return version;
    }
    throw new Error('QR payload is too long');
  }

  function encodeBytes(bytes, version) {
    var bits = [];
    function push(value, length) {
      for (var i = length - 1; i >= 0; i--) bits.push((value >>> i) & 1);
    }
    push(0x4, 4);
    push(bytes.length, version < 10 ? 8 : 16);
    for (var i = 0; i < bytes.length; i++) push(bytes[i], 8);
    var capacity = dataCapacity(version) * 8;
    var terminator = Math.min(4, capacity - bits.length);
    for (var t = 0; t < terminator; t++) bits.push(0);
    while (bits.length % 8) bits.push(0);
    var data = [];
    for (var b = 0; b < bits.length; b += 8) {
      var value = 0;
      for (var k = 0; k < 8; k++) value = (value << 1) | bits[b + k];
      data.push(value);
    }
    var pad = 0xec;
    while (data.length < dataCapacity(version)) {
      data.push(pad);
      pad = pad === 0xec ? 0x11 : 0xec;
    }
    return data;
  }

  function interleave(data, version) {
    var blocks = [];
    var offset = 0;
    VERSIONS[version].blocks.forEach(function (group) {
      for (var i = 0; i < group[0]; i++) {
        var chunk = data.slice(offset, offset + group[1]);
        offset += group[1];
        blocks.push({ data: chunk, ecc: rsEncode(chunk, group[2]) });
      }
    });
    var out = [];
    var maxData = Math.max.apply(null, blocks.map(function (block) { return block.data.length; }));
    var maxEcc = Math.max.apply(null, blocks.map(function (block) { return block.ecc.length; }));
    for (var d = 0; d < maxData; d++) {
      blocks.forEach(function (block) {
        if (d < block.data.length) out.push(block.data[d]);
      });
    }
    for (var e = 0; e < maxEcc; e++) {
      blocks.forEach(function (block) {
        if (e < block.ecc.length) out.push(block.ecc[e]);
      });
    }
    return out;
  }

  function blank(size) {
    var grid = [];
    for (var y = 0; y < size; y++) grid.push(new Array(size).fill(null));
    return grid;
  }

  function setFinder(grid, x, y) {
    for (var dy = -1; dy <= 7; dy++) {
      for (var dx = -1; dx <= 7; dx++) {
        var xx = x + dx;
        var yy = y + dy;
        if (xx < 0 || yy < 0 || xx >= grid.length || yy >= grid.length) continue;
        var on = dx >= 0 && dx <= 6 && dy >= 0 && dy <= 6 && (dx === 0 || dx === 6 || dy === 0 || dy === 6 || (dx >= 2 && dx <= 4 && dy >= 2 && dy <= 4));
        grid[yy][xx] = on ? 1 : 0;
      }
    }
  }

  function setAlign(grid, cx, cy) {
    for (var dy = -2; dy <= 2; dy++) {
      for (var dx = -2; dx <= 2; dx++) {
        var on = Math.max(Math.abs(dx), Math.abs(dy)) !== 1;
        grid[cy + dy][cx + dx] = on ? 1 : 0;
      }
    }
  }

  function reserveFormat(grid) {
    var size = grid.length;
    for (var i = 0; i < 9; i++) {
      if (grid[8][i] === null) grid[8][i] = 0;
      if (grid[i][8] === null) grid[i][8] = 0;
    }
    for (var j = 0; j < 8; j++) {
      if (grid[8][size - 1 - j] === null) grid[8][size - 1 - j] = 0;
      if (grid[size - 1 - j][8] === null) grid[size - 1 - j][8] = 0;
    }
    grid[size - 8][8] = 1;
  }

  function placeData(grid, codewords) {
    var size = grid.length;
    var bits = [];
    codewords.forEach(function (word) {
      for (var i = 7; i >= 0; i--) bits.push((word >>> i) & 1);
    });
    var index = 0;
    var upward = true;
    for (var x = size - 1; x > 0; x -= 2) {
      if (x === 6) x--;
      for (var step = 0; step < size; step++) {
        var y = upward ? size - 1 - step : step;
        for (var dx = 0; dx < 2; dx++) {
          var xx = x - dx;
          if (grid[y][xx] !== null) continue;
          grid[y][xx] = index < bits.length ? bits[index++] : 0;
        }
      }
      upward = !upward;
    }
  }

  function maskBit(mask, x, y) {
    switch (mask) {
      case 0: return (x + y) % 2 === 0;
      case 1: return y % 2 === 0;
      case 2: return x % 3 === 0;
      case 3: return (x + y) % 3 === 0;
      case 4: return (Math.floor(y / 2) + Math.floor(x / 3)) % 2 === 0;
      case 5: return ((x * y) % 2) + ((x * y) % 3) === 0;
      case 6: return (((x * y) % 2) + ((x * y) % 3)) % 2 === 0;
      default: return (((x + y) % 2) + ((x * y) % 3)) % 2 === 0;
    }
  }

  function applyMask(grid, reserved, mask) {
    var size = grid.length;
    var out = grid.map(function (row) { return row.slice(); });
    for (var y = 0; y < size; y++) {
      for (var x = 0; x < size; x++) {
        if (!reserved[y][x] && maskBit(mask, x, y)) out[y][x] ^= 1;
      }
    }
    return out;
  }

  function formatBits(mask) {
    var data = (0 << 3) | mask;
    var bits = data << 10;
    var gen = 0x537;
    for (var i = 14; i >= 10; i--) {
      if ((bits >>> i) & 1) bits ^= gen << (i - 10);
    }
    return ((data << 10) | bits) ^ 0x5412;
  }

  function drawFormat(grid, mask) {
    var size = grid.length;
    var bits = formatBits(mask);
    var positions = [
      [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
      [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8]
    ];
    for (var i = 0; i < 15; i++) {
      var bit = (bits >>> (14 - i)) & 1;
      grid[positions[i][0]][positions[i][1]] = bit;
    }
    for (var j = 0; j < 8; j++) grid[8][size - 1 - j] = (bits >>> j) & 1;
    for (var k = 8; k < 15; k++) grid[size - 15 + k][8] = (bits >>> k) & 1;
  }

  function penalty(grid) {
    var size = grid.length;
    var score = 0;
    function lineScore(get) {
      var run = 1;
      var prev = get(0);
      for (var i = 1; i < size; i++) {
        var cur = get(i);
        if (cur === prev) run++;
        else {
          if (run >= 5) score += run - 2;
          run = 1;
          prev = cur;
        }
      }
      if (run >= 5) score += run - 2;
    }
    for (var y = 0; y < size; y++) lineScore(function (x) { return grid[y][x]; });
    for (var x = 0; x < size; x++) lineScore(function (yy) { return grid[yy][x]; });
    for (var yy = 0; yy < size - 1; yy++) {
      for (var xx = 0; xx < size - 1; xx++) {
        var v = grid[yy][xx];
        if (v === grid[yy][xx + 1] && v === grid[yy + 1][xx] && v === grid[yy + 1][xx + 1]) score += 3;
      }
    }
    var pattern = [1, 0, 1, 1, 1, 0, 1, 0, 0, 0, 0];
    function hasPattern(get) {
      for (var i = 0; i <= size - 11; i++) {
        var ok = true;
        for (var p = 0; p < 11; p++) if (get(i + p) !== pattern[p]) ok = false;
        if (ok) score += 40;
        ok = true;
        for (var q = 0; q < 11; q++) if (get(i + q) !== pattern[10 - q]) ok = false;
        if (ok) score += 40;
      }
    }
    for (var row = 0; row < size; row++) hasPattern(function (x) { return grid[row][x]; });
    for (var col = 0; col < size; col++) hasPattern(function (y) { return grid[y][col]; });
    var dark = 0;
    for (var r = 0; r < size; r++) for (var c = 0; c < size; c++) dark += grid[r][c];
    var percent = (dark * 100) / (size * size);
    score += Math.floor(Math.abs(percent - 50) / 5) * 10;
    return score;
  }

  function build(text) {
    var bytes = Array.from(new TextEncoder().encode(text));
    var version = chooseVersion(bytes.length);
    var spec = VERSIONS[version];
    var data = encodeBytes(bytes, version);
    var codewords = interleave(data, version);
    var grid = blank(spec.size);
    setFinder(grid, 0, 0);
    setFinder(grid, spec.size - 7, 0);
    setFinder(grid, 0, spec.size - 7);
    for (var i = 8; i < spec.size - 8; i++) {
      grid[6][i] = i % 2 === 0 ? 1 : 0;
      grid[i][6] = i % 2 === 0 ? 1 : 0;
    }
    spec.align.forEach(function (cy) {
      spec.align.forEach(function (cx) {
        if ((cx === 6 && cy === 6) || (cx === 6 && cy === spec.size - 7) || (cx === spec.size - 7 && cy === 6)) return;
        setAlign(grid, cx, cy);
      });
    });
    reserveFormat(grid);
    var reserved = grid.map(function (row) { return row.map(function (cell) { return cell !== null; }); });
    placeData(grid, codewords);
    var best = null;
    var bestScore = Infinity;
    for (var mask = 0; mask < 8; mask++) {
      var candidate = applyMask(grid, reserved, mask);
      drawFormat(candidate, mask);
      var score = penalty(candidate);
      if (score < bestScore) {
        bestScore = score;
        best = candidate;
      }
    }
    return best;
  }

  function toSvg(text) {
    var grid = build(text);
    var size = grid.length;
    var quiet = 4;
    var dim = size + quiet * 2;
    var cells = [];
    for (var y = 0; y < size; y++) {
      for (var x = 0; x < size; x++) {
        if (grid[y][x]) cells.push('<rect x="' + (x + quiet) + '" y="' + (y + quiet) + '" width="1" height="1"/>');
      }
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + dim + ' ' + dim + '" width="180" height="180" shape-rendering="crispEdges" role="img" aria-label="QR"><rect width="' + dim + '" height="' + dim + '" fill="#fff"/>' + cells.join('') + '</svg>';
  }

  global.docuqrQrSvg = toSvg;
})(window);
