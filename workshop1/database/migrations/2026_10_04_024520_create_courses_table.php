<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
public function up(): void
{
Schema::create(&#39;courses&#39;, function (Blueprint $table) {
$table-&gt;id();
$table-&gt;string(&#39;name&#39;);
$table-&gt;text(&#39;description&#39;);
$table-&gt;unsignedInteger(&#39;duration&#39;); // weeks
$table-&gt;decimal(&#39;fee&#39;, 8, 2);
$table-&gt;enum(&#39;difficulty&#39;, [&#39;Easy&#39;, &#39;Medium&#39;, &#39;Hard&#39;]);
$table-&gt;boolean(&#39;is_active&#39;)-&gt;default(true);
$table-&gt;timestamps();
});
}
public function down(): void
{
Schema::dropIfExists(&#39;courses&#39;);
}
};
