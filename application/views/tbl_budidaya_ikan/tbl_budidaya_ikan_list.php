<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-warning box-solid">

                    <div class="box-header">
                        <h3 class="box-title">KELOLA DATA BUDIDAYA IKAN KELAUTAN</h3>
                    </div>

                    <div class="box-body">
                        <div class='row'>
                            <div class='col-md-9'>
                                <div style="padding-bottom: 10px;"'>
    <?php echo anchor(site_url('tbl_budidaya_ikan/create'), '<i class="fa fa-wpforms" aria-hidden="true"></i> Tambah Data', 'class="btn btn-danger btn-sm"'); ?>

		<?php echo anchor(site_url('tbl_budidaya_ikan/excel'), '<i class="fa fa-file-excel-o" aria-hidden="true"></i> Export Ms Excel', 'class="btn btn-success btn-sm"'); ?></div>
            </div>
            <div class=' col-md-3'>
                                    <form action="<?php echo site_url('tbl_budidaya_ikan/index'); ?>" class="form-inline" method="get">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="q" value="<?php echo $q; ?>">
                                            <span class="input-group-btn">
                                                <?php
                                                if ($q <> '') {
                                                ?>
                                                    <a href="<?php echo site_url('tbl_budidaya_ikan'); ?>" class="btn btn-default">Reset</a>
                                                <?php
                                                }
                                                ?>
                                                <button class="btn btn-primary" type="submit">Search</button>
                                            </span>
                                        </div>
                                    </form>
                                </div>
                            </div>


                            <div class="row" style="margin-bottom: 10px">
                                <div class="col-md-4 text-center">
                                    <div style="margin-top: 8px" id="message">
                                        <?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?>
                                    </div>
                                </div>
                                <div class="col-md-1 text-right">
                                </div>
                                <div class="col-md-3 text-right">

                                </div>
                            </div>
                            <table class="table table-bordered" style="margin-bottom: 10px">
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Jml Pembudidaya</th>
                                    <th>Jml Nominal</th>
                                    <th>Jml Berat</th>
                                    <th>Action</th>
                                </tr><?php
                                        foreach ($tbl_budidaya_ikan_data as $tbl_budidaya_ikan) {
                                        ?>
                                    <tr>
                                        <td width="10px"><?php echo ++$start ?></td>
                                        <td><?php echo $tbl_budidaya_ikan->kategori ?></td>
                                        <td><?php echo $tbl_budidaya_ikan->jml_pembudidaya ?></td>
                                        <td><?php echo $tbl_budidaya_ikan->jml_nominal ?></td>
                                        <td><?php echo $tbl_budidaya_ikan->jml_berat ?></td>
                                        <td style="text-align:center" width="200px">
                                            <?php
                                            echo anchor(
                                                site_url('tbl_budidaya_ikan/read/' . $tbl_budidaya_ikan->id),
                                                '<i class="fa fa-eye" aria-hidden="true"></i>',
                                                'class="btn btn-danger btn-sm"'
                                            );
                                            echo '  ';

                                            echo anchor(
                                                site_url('tbl_budidaya_ikan/update/' . $tbl_budidaya_ikan->id),
                                                '<i class="fa fa-pencil-square-o" aria-hidden="true"></i>',
                                                'class="btn btn-danger btn-sm"'
                                            );
                                            echo '  ';
                                            echo anchor(
                                                site_url('tbl_budidaya_ikan/delete/' . $tbl_budidaya_ikan->id),
                                                '<i class="fa fa-trash-o" aria-hidden="true"></i>',
                                                'class="btn btn-danger btn-sm" onclick="return confirm(\'Are You Sure ?\')"'
                                            );
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                        }
                                ?>
                            </table>
                            <div class="row">
                                <div class="col-md-6">

                                </div>
                                <div class="col-md-6 text-right">
                                    <?php echo $pagination ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>