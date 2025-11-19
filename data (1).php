<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Deforestasi</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<header class="bg-green-800 text-white p-4 text-center text-2xl font-bold">
  Data Deforestasi Indonesia
</header>

<div class="container mx-auto mt-8 p-6 bg-white rounded-lg shadow">
  <table class="min-w-full border text-center">
    <thead class="bg-green-700 text-white">
      <tr>
        <th class="px-4 py-2">No</th>
        <th class="px-4 py-2">Provinsi</th>
        <th class="px-4 py-2">Tahun</th>
        <th class="px-4 py-2">Luas Deforestasi (Ha)</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $data = mysqli_query($koneksi, "SELECT * FROM tb_deforestasi");
      while($row = mysqli_fetch_array($data)){
        echo "<tr class='border-b hover:bg-gray-50'>
          <td class='py-2'>{$no}</td>
          <td>{$row['provinsi']}</td>
          <td>{$row['tahun']}</td>
          <td>{$row['luas_deforestasi']}</td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>
