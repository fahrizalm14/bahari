<div class="content-wrapper">

	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA PEMBUDIDAYA</h3>
			</div>

			<table class='table table-bordered'>


				<tr>
					<td>Nama</td>
					<td><?php echo $nama; ?></td>
				</tr>

				<tr>
					<td>Alamat</td>
					<td><?php echo $kecamatan; ?></td>
				</tr>
				<tr>
					<td>No Hp</td>
					<td><?php echo $no_hp; ?></td>
				</tr>

				<tr>
					<td>Kategori</td>
					<td><?php echo $kategori; ?></td>
				</tr>

				<tr>
					<td></td>
					<td><a href="<?php echo site_url('tbl_pembudidaya') ?>" class="btn btn-default">Kembali</a></td>
				</tr>

			</table>
		</div>
	</section>
</div>