<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bubble Sort UI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3">Bubble Sort Visual</h3>
          <form method="post" class="row g-3" id="sortForm">
            <div class="col-12">
              <label class="form-label">Enter numbers with comma next to it</label>
              <input type="text" name="numbers" class="form-control" placeholder="e.g. 9,2,7,4,3" required value="<?php echo isset($_POST['numbers']) ? htmlspecialchars($_POST['numbers']) : ''; ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Order</label>
              <select name="order" class="form-select">
                <option value="asc" <?php echo (isset($_POST['order']) && $_POST['order']==='asc')? 'selected': ''; ?>>Ascending</option>
                <option value="desc" <?php echo (isset($_POST['order']) && $_POST['order']==='desc')? 'selected': ''; ?>>Descending</option>
              </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
              <button type="submit" class="btn btn-secondary w-100">Sort</button>
            </div>
          </form>
          <?php
          function bubbleSort($arr, $order) {
              $n = count($arr);
              $swaps = 0;
              for ($i = 0; $i < $n - 1; $i++) {
                  for ($j = 0; $j < $n - $i - 1; $j++) {
                      if (($order == "asc" && $arr[$j] > $arr[$j+1]) || ($order == "desc" && $arr[$j] < $arr[$j+1])) {
                          $tmp = $arr[$j];
                          $arr[$j] = $arr[$j+1];
                          $arr[$j+1] = $tmp;
                          $swaps++;
                      }
                  }
              }
              return ["sorted" => $arr, "swaps" => $swaps];
          }

          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
              $raw = str_replace(' ', '', $_POST['numbers']);
              $pieces = array_filter(explode(',', $raw), function($v){ return $v !== ''; });
              $numbers = array_map('intval', $pieces);
              $order = ($_POST['order'] === 'desc') ? 'desc' : 'asc';
              $result = bubbleSort($numbers, $order);
              echo '<hr class="my-4">';
              echo '<div class="row">';
              echo '<div class="col-md-4 mb-3">';
              echo '<div class="card">';
              echo '<div class="card-body">';
              echo '<h6 class="card-subtitle mb-2 text-muted">Original Array</h6>';
              echo '<p class="fs-6">[' . implode(', ', $numbers) . ']</p>';
              echo '</div></div></div>';
              echo '<div class="col-md-4 mb-3">';
              echo '<div class="card border-success">';
              echo '<div class="card-body">';
              echo '<h6 class="card-subtitle mb-2 text-muted">Sorted (' . htmlspecialchars($order) . ')</h6>';
              echo '<p class="fs-6">[' . implode(', ', $result['sorted']) . ']</p>';
              echo '</div></div></div>';
              echo '<div class="col-md-4 mb-3">';
              echo '<div class="card border-info">';
              echo '<div class="card-body">';
              echo '<h6 class="card-subtitle mb-2 text-muted">Total Swaps</h6>';
              echo '<p class="fs-4 fw-bold">' . $result['swaps'] . '</p>';
              echo '</div></div></div>';
              echo '</div>';
          }
          ?>
        </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>