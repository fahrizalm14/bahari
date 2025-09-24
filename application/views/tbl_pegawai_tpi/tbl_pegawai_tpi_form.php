<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA PEGAWAI TPI</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">

				<table class='table table-bordered'>

					<tr>
						<td width='200'>Nama <?php echo form_error('nama') ?></td>
						<td><input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" value="<?php echo $nama; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Nik <?php echo form_error('nik') ?></td>
						<td><input type="text" class="form-control" name="nik" id="nik" placeholder="Nik" value="<?php echo $nik; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Jabatan <?php echo form_error('jabatan') ?></td>
						<td><input type="text" class="form-control" name="jabatan" id="jabatan" placeholder="Jabatan" value="<?php echo $jabatan; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Tpi <?php echo form_error('tpi') ?></td>
						<td>
							<select class="form-control" name="tpi" id="tpi" value="<?php echo $tpi; ?>">
								<option value="">Pilih TPI</option>
								<?php foreach ($opsi_tpi as $row): ?>
									<option value="<?php echo $row->nama; ?>" <?php echo ($tpi == $row->nama) ? 'selected' : ''; ?>>
										<?php echo $row->nama; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>

					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id" value="<?php echo $id; ?>" />
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button>
							<a href="<?php echo site_url('tbl_pegawai_tpi') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>

				</table>
			</form>
		</div>
	</section>
</div>