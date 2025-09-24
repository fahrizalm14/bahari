<div class="content-wrapper">

	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA PEGAWAI DISLUTKAN</h3>
			</div>

			<table class='table table-bordered'>


				<tr>
					<td>Nip</td>
					<td><?php echo $nip; ?></td>
				</tr>

				<tr>
					<td>Nik</td>
					<td><?php echo $nik; ?></td>
				</tr>

				<tr>
					<td>Npwp</td>
					<td><?php echo $npwp; ?></td>
				</tr>

				<tr>
					<td>Nama</td>
					<td><?php echo $nama; ?></td>
				</tr>

				<tr>
					<td>Email</td>
					<td><?php echo $email; ?></td>
				</tr>

				<tr>
					<td>No Hp</td>
					<td><?php echo $no_hp; ?></td>
				</tr>

				<tr>
					<td>Tipe</td>
					<td><?php echo $tipe; ?></td>
				</tr>

				<tr>
					<td></td>
					<td><a href="<?php echo site_url('tbl_pegawai') ?>" class="btn btn-default">Kembali</a></td>
				</tr>

			</table>
		</div>
	</section>
</div>