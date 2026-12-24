--TEST--
Check that eio_read result is truncated to the number of bytes actually read
--SKIPIF--
<?php if (!extension_loaded("eio")) die("skip eio extension is not loaded"); ?>
--FILE--
<?php
$temp_filename = __DIR__ . "/eio-read-short.tmp";
file_put_contents($temp_filename, "0123456789");

eio_open($temp_filename, EIO_O_RDONLY, 0, EIO_PRI_DEFAULT, function ($data, $fd) {
	eio_read($fd, 65536, 0, EIO_PRI_DEFAULT, function ($data, $result) use ($fd) {
		var_dump(strlen($result));
		var_dump($result);
		eio_close($fd);
	});
});
eio_event_loop();
?>
--CLEAN--
<?php
@unlink(__DIR__ . "/eio-read-short.tmp");
?>
--EXPECT--
int(10)
string(10) "0123456789"
