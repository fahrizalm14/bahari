<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA PEGAWAI DISLUTKAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">

				<table class='table table-bordered'>

					<tr>
						<td width='200'>Nip <?php echo form_error('nip') ?></td>
						<td><input type="text" class="form-control" name="nip" id="nip" placeholder="Nip" value="<?php echo $nip; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Nik <?php echo form_error('nik') ?></td>
						<td><input type="text" class="form-control" name="nik" id="nik" placeholder="Nik" value="<?php echo $nik; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Npwp <?php echo form_error('npwp') ?></td>
						<td><input type="text" class="form-control" name="npwp" id="npwp" placeholder="Npwp" value="<?php echo $npwp; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Nama <?php echo form_error('nama') ?></td>
						<td><input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" value="<?php echo $nama; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Email <?php echo form_error('email') ?></td>
						<td><input type="text" class="form-control" name="email" id="email" placeholder="Email" value="<?php echo $email; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>No Hp <?php echo form_error('no_hp') ?></td>
						<td><input type="text" class="form-control" name="no_hp" id="no_hp" placeholder="No Hp" value="<?php echo $no_hp; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Tipe <?php echo form_error('tipe') ?></td>
						<td>
							<select class="form-control" name="tipe" id="tipe" value="<?php echo $tipe; ?>">
								<option value="">Pilih tipe pegawai</option>
								<option value="ASN" <?php echo ("ASN" == $tipe) ? 'selected' : ''; ?>>
									ASN
								</option>
								<option value="NON ASN" <?php echo ("NON ASN" == $tipe) ? 'selected' : ''; ?>>
									NON ASN
								</option>
							</select>
						</td>
					</tr>

					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id" value="<?php echo $id; ?>" />
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button>
							<a href="<?php echo site_url('tbl_pegawai') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>

				</table>
			</form>
		</div>
	</section>
</div>