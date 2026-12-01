<?php

namespace App\Models;

use CodeIgniter\Model;


class Releasekaryawan_Model extends Model
{
    public function release_karyawan($filter)
    {
        $rilis_form = $this->db->query(
            "SELECT * FROM tblfile_form_release WHERE urutan_release = 1 AND tgl_rilis = ?",
            [$filter]
        )->getResultArray();
        $data = [];
        foreach ($rilis_form as $rilis_form) {
            $id = $rilis_form['idform_release'];
            $query = "SELECT tblfile_form_release.*,
                     (SELECT tbltrn_production1.cycletime FROM tbltrn_production1 WHERE tbltrn_production1.routecardno = tblfile_form_release.rc_no_release LIMIT 1) AS cycletime,
                     (SELECT tblmas_finishgood.fgcodegen FROM tblmas_finishgood WHERE tblmas_finishgood.idfg = tblfile_form_release.idfg_release LIMIT 1) AS fgcodegen_release,
                     (SELECT tblmas_finishgood.fgcodeint FROM tblmas_finishgood WHERE tblmas_finishgood.idfg = tblfile_form_release.idfg_release LIMIT 1) AS fgcodeint_release,
                     (SELECT tblmas_finishgood.int_density FROM tblmas_finishgood WHERE tblmas_finishgood.idfg = tblfile_form_release.idfg_release LIMIT 1) AS int_density_release,
                     (SELECT tblmas_finishgood.fgweight FROM tblmas_finishgood WHERE tblmas_finishgood.idfg = tblfile_form_release.idfg_release LIMIT 1) AS fgweight_release,
                     (SELECT tblfile_mould_size.mould_size FROM tblfile_mould_size WHERE tblfile_mould_size.id = tblfile_form_release.mould_size_release LIMIT 1) AS mould_size_release,
                     (SELECT tblfile_mould_status.mould_name FROM tblfile_mould_status WHERE tblfile_mould_status.id = tblfile_form_release.mould_status_release LIMIT 1) AS mould_status_release
					 FROM tblfile_form_release
					 WHERE tblfile_form_release.tgl_rilis = ?
					   AND (tblfile_form_release.idform_release = ? OR tblfile_form_release.gabung_release = ?)";
            array_push($data, $this->db->query($query, [$filter, $id, $id])->getResultArray());
        }
        return $data;
    }

    public function release_note_karyawan($filter)
    {
        if ($filter) {
            $note = "SELECT * FROM tblfile_form_note_release WHERE tgl_rilis = ?";
            $data = $this->db->query($note, [$filter])->getResultArray();

            return $data;
        }
    }

    public function release_maintenance_karyawan($filter)
    {
        if ($filter) {
            $mtn = "SELECT * FROM tblfile_form_maintenance_release WHERE tgl_rilis = ?";
            $data = $this->db->query($mtn, [$filter])->getResultArray();

            return $data;
        }
    }
}
