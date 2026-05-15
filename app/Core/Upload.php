<?php

namespace App\Core;

trait Upload
{
    protected $filename;
    protected $tmp_name;
    public $file = [];
    protected $max_file_size; // in MB
    protected $destination;
    protected $default_permissions = 0750;
    protected $root;
    protected $errors = [];

    // Define missing internal structures
    protected $callbacks = ['check_file_size'];

    protected function create_new_filename($original_name) {
        $ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $new_name = sha1(mt_rand(1, 9999) . $this->destination . uniqid()) . time();
        $this->filename = $ext ? $new_name . '.' . $ext : $new_name;
    }

    public function set_filename($filename) {
        $this->filename = $filename;
    }

    protected function save_file() {
        if (empty($this->filename)) {
            $this->create_new_filename($this->file['name'] ?? 'unknown');
        }

        $this->file['new_filename'] = $this->filename;
        $this->file['full_path'] = $this->root . $this->destination . $this->filename;
        $this->file['relative_path'] = $this->destination . $this->filename;

        if (move_uploaded_file($this->tmp_name, $this->file['full_path'])) {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            return "{$protocol}://{$_SERVER['HTTP_HOST']}/{$this->file['relative_path']}";
        } else {
            throw new \Exception('Upload: Failed to move uploaded file.');
        }
    }

    public function upload(array $file, $destination)
    {
        $this->root = $_SERVER['DOCUMENT_ROOT'] . DIRECTORY_SEPARATOR;
        $this->file = $file;
        $this->tmp_name = $file['tmp_name'];

        if (!$this->set_destination($destination)) {
            throw new \Exception('Upload: Cannot create destination directory.');
        }

        // Basic validation before saving
        if (!$this->check_file_array($file)) {
            throw new \Exception('Upload: Invalid file array.');
        }

        return $this->save_file();
    }

    protected function set_destination($destination) {
        // Clean up slashes and set path
        $this->destination = trim($destination, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $full_path = $this->root . $this->destination;

        if (!is_dir($full_path)) {
            return mkdir($full_path, $this->default_permissions, true);
        }
        return is_writable($full_path);
    }

    protected function check_file_array($file) {
        return isset($file['error']) && $file['error'] === UPLOAD_ERR_OK && !empty($file['tmp_name']);
    }

     protected function get_file_size() {

		return filesize($this->tmp_name);

	}

    protected function get_file_mime() {
        // mime_content_type — Detect MIME Content-type for a file
		return mime_content_type($this->tmp_name);

	}

    protected function check_file_size($filename) {

		if (!empty($filename->max_file_size)) {

			$file_size_in_mb = $this->bytes_to_mb(filesize($filename));

			if ($filename->max_file_size <= $file_size_in_mb) {

				$filename->set_error('File is too big.');

			}
		}
    }

    protected function bytes_to_mb($bytes) {
        return round($bytes / 1048576, 2);
    }

    protected function set_error($msg) {
        $this->errors[] = $msg;
    }

    public function get_errors() {
        return $this->errors;
    }
}