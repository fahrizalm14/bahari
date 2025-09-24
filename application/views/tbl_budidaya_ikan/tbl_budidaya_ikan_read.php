<div class="content-wrapper">

	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA BUDIDAYA IKAN KELAUTAN</h3>
			</div>

			<table class='table table-bordered'>
				<tr>
					<td>Kategori</td>
					<td><?php echo $kategori; ?></td>
				</tr>

				<tr>
					<td>Jml Pembudidaya</td>
					<td><?php echo $jml_pembudidaya; ?></td>
				</tr>

				<tr>
					<td>Jml Nominal</td>
					<td><?php echo $jml_nominal; ?></td>
				</tr>

				<tr>
					<td>Jml Berat</td>
					<td><?php echo $jml_berat; ?></td>
				</tr>

				<tr>
					<td></td>
					<td><a href="<?php echo site_url('tbl_budidaya_ikan') ?>" class="btn btn-default">Kembali</a></td>
				</tr>

			</table>
		</div>
	</section>
</div>