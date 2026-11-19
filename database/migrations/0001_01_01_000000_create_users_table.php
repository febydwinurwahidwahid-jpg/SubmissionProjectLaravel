public function up(): void 
{ 
    Schema::create('mahasiswas', function (Blueprint $table) { 
        $table->id(); 
        $table->foreignId('jurusan_id')->constrained()->restrictOnDelete(); 
        $table->string('nim', 12)->unique(); 
        $table->string('nama', 100); 
        $table->date('tanggal_lahir')->nullable(); 
        $table->timestamps(); 
    }); 
} 

public function down(): void 
{ 
    Schema::dropIfExists('mahasiswas'); 
}