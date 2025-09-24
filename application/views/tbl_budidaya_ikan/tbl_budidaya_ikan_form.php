<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA BUDIDAYA IKAN KELAUTAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">

				<table class='table table-bordered'>
					<input type="hidden" class="form-control" name="kecamatan" id="kecamatan" placeholder="Jml Pembudidaya" value="<?php echo $kecamatan; ?>" />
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
						<td width='200'>Bulan <?php echo form_error('bulan') ?></td>
						<td>
							<select class="form-control" name="bulan" id="bulan" value="<?php echo $bulan; ?>">
								<option value="">Pilih bulan</option>
								<option value="JANUARI" <?php echo ("JANUARI" == $bulan) ? 'selected' : ''; ?>>
									JANUARI
								</option>
								<option value="FEBRUARI" <?php echo ("FEBRUARI" == $bulan) ? 'selected' : ''; ?>>
									FEBRUARI
								</option>
								<option value="MARET" <?php echo ("MARET" == $bulan) ? 'selected' : ''; ?>>
									MARET
								</option>
								<option value="APRIL" <?php echo ("APRIL" == $bulan) ? 'selected' : ''; ?>>
									APRIL
								</option>
								<option value="MEI" <?php echo ("MEI" == $bulan) ? 'selected' : ''; ?>>
									MEI
								</option>
								<option value="JUNI" <?php echo ("JUNI" == $bulan) ? 'selected' : ''; ?>>
									JUNI
								</option>
								<option value="JULI" <?php echo ("JULI" == $bulan) ? 'selected' : ''; ?>>
									JULI
								</option>
								<option value="AGUSTUS" <?php echo ("AGUSTUS" == $bulan) ? 'selected' : ''; ?>>
									AGUSTUS
								</option>
								<option value="SEPTEMBER" <?php echo ("SEPTEMBER" == $bulan) ? 'selected' : ''; ?>>
									SEPTEMBER
								</option>
								<option value="OKTOBER" <?php echo ("OKTOBER" == $bulan) ? 'selected' : ''; ?>>
									OKTOBER
								</option>
								<option value="NOVEMBER" <?php echo ("NOVEMBER" == $bulan) ? 'selected' : ''; ?>>
									NOVEMBER
								</option>
								<option value="DESEMBER" <?php echo ("DESEMBER" == $bulan) ? 'selected' : ''; ?>>
									DESEMBER
								</option>
							</select>
						</td>
					</tr>
					<tr>
						<td width='200'>Jml Pembudidaya <?php echo form_error('jml_pembudidaya') ?></td>
						<td><input type="text" class="form-control" name="jml_pembudidaya" id="jml_pembudidaya" placeholder="Jml Pembudidaya" value="<?php echo $jml_pembudidaya; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Jml Nominal (Rp) <?php echo form_error('jml_nominal') ?></td>
						<td><input type="text" class="form-control" name="jml_nominal" id="jml_nominal" placeholder="Jml Nominal" value="<?php echo $jml_nominal; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Jml Berat (Kwintal) <?php echo form_error('jml_berat') ?></td>
						<td><input type="text" class="form-control" name="jml_berat" id="jml_berat" placeholder="Jml Berat" value="<?php echo $jml_berat; ?>" /></td>
					</tr>

					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id" value="<?php echo $id; ?>" />
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button>
							<a href="<?php echo site_url('tbl_budidaya_ikan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>

				</table>
			</form>
		</div>
	</section>
</div>