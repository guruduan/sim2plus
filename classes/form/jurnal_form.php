<?php
namespace local_jurnalmengajar\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class jurnal_form extends \moodleform {

    public function definition() {
        global $DB;
        $mform = $this->_form;

        // Mode form
        $mode = isset($this->_customdata['mode']) ? $this->_customdata['mode'] : 'input';

        // Hidden ID
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        // Kelas
        $cohorts = $DB->get_records_menu('cohort', null, 'name ASC', 'id, name') ?? [];
        $kelas_options = ['' => '-- Pilih Kelas --'];

        if (!empty($cohorts)) {
            $kelas_options += $cohorts;
        }

        $mform->addElement('select', 'kelas', 'Kelas', $kelas_options);
        $mform->addRule('kelas', 'Silakan pilih kelas', 'required');
        $mform->setType('kelas', PARAM_INT);

        // Jam ke
        $mform->addElement('text', 'jamke', 'Jam Pelajaran Ke');
        $mform->setType('jamke', PARAM_TEXT);
        $mform->addRule('jamke', 'Format angka dan koma', 'regex', '/^\d+(,\d+)*$/', 'client');
        $mform->addRule('jamke', null, 'required', null, 'client');

        // Mapel
        $mapel_setting = get_config('local_jurnalmengajar', 'mapel_list');
        $mapel_options = ['' => '- Pilih Mata Pelajaran -'];

        $mapel_array = !empty($mapel_setting)
            ? explode(',', $mapel_setting)
            : ['Fisika', 'Matematika', 'Bahasa Indonesia'];

        foreach ($mapel_array as $mapel) {
            $mapel = trim($mapel);
            if ($mapel !== '') {
                $mapel_options[$mapel] = $mapel;
            }
        }

        $mform->addElement('select', 'matapelajaran', 'Mata Pelajaran', $mapel_options);
        $mform->setType('matapelajaran', PARAM_TEXT);
        $mform->addRule('matapelajaran', null, 'required');

        // Materi
        $mform->addElement('textarea', 'materi', 'Materi', 'rows="3" cols="60"');
        $mform->setType('materi', PARAM_RAW);
        $mform->addRule('materi', null, 'required');

        // Aktivitas
        $mform->addElement('textarea', 'aktivitas', 'Aktivitas KBM', 'rows="3" cols="60"');
        $mform->setType('aktivitas', PARAM_RAW);
        $mform->addRule('aktivitas', null, 'required');

        // Absen
        $mform->addElement('html', '<div id="absen-area"><em>Silakan pilih kelas...</em></div>');
        $mform->addElement('textarea', 'absen', 'Murid Tidak Hadir', 'readonly');
        $mform->setType('absen', PARAM_RAW);

        // Keterangan
        $mform->addElement('textarea', 'keterangan', 'Keterangan Tambahan');
        $mform->setType('keterangan', PARAM_RAW);

        $this->add_action_buttons(true, 'Simpan Jurnal');

        // JS tetap di sini
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (!preg_match('/^\d+(,\d+)*$/', $data['jamke'])) {
            $errors['jamke'] = 'Format harus angka dan koma';
        }

        if (empty($data['kelas'])) {
            $errors['kelas'] = 'Kelas wajib dipilih';
        }

        return $errors;
    }
}
