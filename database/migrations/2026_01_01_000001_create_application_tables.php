<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users', function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->rememberToken();$t->timestamps();});
  Schema::create('businesses', function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('name')->nullable();$t->string('city')->nullable();$t->string('category')->default('general');$t->text('notes')->nullable();$t->json('links');$t->json('research')->nullable();$t->json('facts')->nullable();$t->json('approved')->nullable();$t->string('status')->default('draft');$t->timestamps();});
  Schema::create('sources', function(Blueprint $t){$t->id();$t->foreignId('business_id')->constrained()->cascadeOnDelete();$t->string('kind');$t->string('title');$t->text('url')->nullable();$t->string('path')->nullable();$t->string('mime')->nullable();$t->longText('content')->nullable();$t->string('status')->default('pending');$t->text('error')->nullable();$t->timestamps();});
  Schema::create('websites', function(Blueprint $t){$t->id();$t->foreignId('business_id')->unique()->constrained()->cascadeOnDelete();$t->string('slug')->unique();$t->json('draft');$t->json('published')->nullable();$t->unsignedInteger('revision')->default(1);$t->timestamp('published_at')->nullable();$t->timestamps();});
  Schema::create('website_versions', function(Blueprint $t){$t->id();$t->foreignId('website_id')->constrained()->cascadeOnDelete();$t->json('snapshot');$t->timestamps();});
  Schema::create('enquiries', function(Blueprint $t){$t->id();$t->foreignId('website_id')->constrained()->cascadeOnDelete();$t->string('name');$t->string('email');$t->text('message');$t->timestamps();});
 }
 public function down(): void {foreach(['enquiries','website_versions','websites','sources','businesses','users'] as $table) Schema::dropIfExists($table);}
};
