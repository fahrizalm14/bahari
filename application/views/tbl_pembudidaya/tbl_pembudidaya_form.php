<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA PEMBUDIDAYA</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">

				<table class='table table-bordered'>

					<tr>
						<td width='200'>Nama <?php echo form_error('nama') ?></td>
						<td><input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" value="<?php echo $nama; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Alamat <?php echo form_error('kecamatan') ?></td>
						<td><input type="text" class="form-control" name="kecamatan" id="kecamatan" placeholder="Alamat" value="<?php echo $kecamatan; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Kategori <?php echo form_error('kategori') ?></td>
						<td>

							<select class="form-control" name="kategori" id="kategori" value="<?php echo $kategori; ?>">
								<option value="">Pilih Kategori</option>
								<?php foreach ($opsi_kategori as $row): ?>
									<option value="<?php echo $row->nama; ?>" <?php echo ($kategori == $row->nama) ? 'selected' : ''; ?>>
										<?php echo $row->nama; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<td width='200'>No Hp <?php echo form_error('no_hp') ?></td>
						<td><input type="text" class="form-control" name="no_hp" id="no_hp" placeholder="08xxxxx" value="<?php echo $no_hp; ?>" /></td>
					</tr>
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id" value="<?php echo $id; ?>" />
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button>
							<a href="<?php echo site_url('tbl_pembudidaya') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>

				</table>
			</form>
		</div>
	</section>
</div>