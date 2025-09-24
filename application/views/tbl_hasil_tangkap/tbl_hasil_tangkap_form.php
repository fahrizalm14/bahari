<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA HASIL PERIKANAN TANGKAP</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">

				<table class='table table-bordered'>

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
						<td width='200'>Hasil <?php echo form_error('hasil') ?></td>
						<td><input type="text" class="form-control" name="hasil" id="hasil" placeholder="Hasil" value="<?php echo $hasil; ?>" /></td>
					</tr>

					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id" value="<?php echo $id; ?>" />
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button>
							<a href="<?php echo site_url('tbl_hasil_tangkap') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>

				</table>
			</form>
		</div>
	</section>
</div>