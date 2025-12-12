public function up()
{
    Schema::create('buku_digitals', function (Blueprint $table) {
        $table->id();
        $table->string('judul');           
        $table->string('penulis')->nullable();
        $table->string('file_pdf');        
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}
