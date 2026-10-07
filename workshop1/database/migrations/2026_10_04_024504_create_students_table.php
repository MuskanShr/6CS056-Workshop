<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
public function up(): void
{
Schema::create(&#39;students&#39;, function (Blueprint $table) {
$table-&gt;id();
$table-&gt;string(&#39;name&#39;);
$table-&gt;string(&#39;email&#39;)-&gt;unique();
$table-&gt;string(&#39;phone&#39;);
$table-&gt;string(&#39;address&#39;);
$table-&gt;date(&#39;date_of_birth&#39;);
$table-&gt;timestamps(); // created_at, updated_at
});
}
public function down(): void

{
Schema::dropIfExists(&#39;students&#39;);
}
};