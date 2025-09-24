<div class="content-wrapper">

	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA HASIL PERIKANAN TANGKAP</h3>
			</div>

			<table class='table table-bordered'>


				<tr>
					<td>Tpi</td>
					<td><?php echo $tpi; ?></td>
				</tr>

				<tr>
					<td>Bulan</td>
					<td><?php echo $bulan; ?></td>
				</tr>

				<tr>
					<td>Hasil</td>
					<td><?php echo $hasil; ?></td>
				</tr>

				<tr>
					<td></td>
					<td><a href="<?php echo site_url('tbl_hasil_tangkap') ?>" class="btn btn-default">Kembali</a></td>
				</tr>

			</table>
		</div>
	</section>
</div>