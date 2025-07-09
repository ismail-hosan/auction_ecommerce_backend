<?php

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug');
            $table->json('images');
            $table->text('description');
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Category::class);
            $table->foreignIdFor(SubCategory::class);
            $table->string('country');
            $table->string('city');
            $table->string('address');
            $table->integer('stock')->default(1);
            $table->enum('type', ['auction', 'sale']);
            $table->integer('bid')->default(0);
            $table->integer('ship_within')->default(0)->comment('in days');
            $table->float('price', 8, 2)->nullable();
            $table->float('starting_price', 8, 2)->nullable();
            $table->timestamp('auction_end_at')->nullable();
            $table->text('care_guide')->nullable();
            $table->foreignId('winner_id')->nullable()->constrained('users');
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
