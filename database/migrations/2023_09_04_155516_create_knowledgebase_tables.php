<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use App\Helpers\Blueprint;
use App\Helpers\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS knowledgebase');
        Schema::create("knowledgebase.articles", function (Blueprint $table) {
            $table->id();
            $table->string("slug", 100);
            $table->string("title", 100);
            $table->string("description")->nullable();
            $table->integer("order");
            $table->text("content")->nullable();
            $table->boolean("is_published")->default(false);
            $table->foreignId('application_id')->constrained();
            $table->log(isSoftdelete: true, userLog: true);
        });

        Schema::create("knowledgebase.table_of_contents", function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained();
            $table->string("slug", 100);
            $table->string("title", 100);
            $table->string("description")->nullable();
            $table->integer("level");
            $table->string("descendant");
            $table->bigInteger("parent_id")->nullable();
            $table->foreign('parent_id')->references('id')->on('knowledgebase.table_of_contents');
            $table->log(isSoftdelete: true, userLog: true);
        });

        Schema::create("knowledgebase.table_of_contents_articles", function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_of_content_id')->constrained("knowledgebase.table_of_contents");
            $table->foreignId('article_id')->constrained("knowledgebase.articles");
            $table->integer('order')->nullable();
            $table->log(isSoftdelete: true);
        });

        Schema::create("knowledgebase.tags", function (Blueprint $table) {
            $table->id();
            $table->string("key", 100);
            $table->string("name", 100);
            $table->log(isSoftdelete: true);
        });

        Schema::create("knowledgebase.articles_tags", function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained("knowledgebase.articles");
            $table->foreignId('tag_id')->constrained("knowledgebase.tags");
            $table->log(isSoftdelete: true);
        });

        Schema::create('knowledgebase.related_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained("knowledgebase.articles");
            $table->foreignId('related_article_id')->constrained("knowledgebase.articles");
            $table->integer('order')->nullable();
            $table->log(isSoftdelete: true, userLog: true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP SCHEMA IF EXISTS knowledgebase CASCADE');
        Schema::dropIfExists("knowledgebase.articles");
        Schema::dropIfExists("knowledgebase.table_of_contents");
        Schema::dropIfExists("knowledgebase.table_of_contents_articles");
        Schema::dropIfExists("knowledgebase.tags");
        Schema::dropIfExists("knowledgebase.articles_tags");
    }
};
