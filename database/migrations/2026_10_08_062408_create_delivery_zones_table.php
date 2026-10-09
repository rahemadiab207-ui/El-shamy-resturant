<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. جدول مناطق التوصيل
        if (!Schema::hasTable('delivery_zones')) {
            Schema::create('delivery_zones', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // اسم المنطقة (مثلاً: الأولى، أو المصانع الأول)
                $table->string('type'); // نوع المنطقة: 'city' للمدينة أو 'factories' للمصانع
                $table->decimal('motorcycle_price', 8, 2); // سعر الموتوسيكل للمنطقة
                $table->decimal('taxi_price', 8, 2)->nullable(); // سعر التاكسي (لو موحد أو خاص)
                $table->timestamps();
            });
        }

        // 2. تحديث جدول الطلبات لإضافة أعمدة التوصيل
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_zone_id')) {
                $table->unsignedBigInteger('delivery_zone_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'vehicle_type')) {
                $table->string('vehicle_type')->nullable(); // 'motorcycle' أو 'taxi'
            }
            if (!Schema::hasColumn('orders', 'delivery_fee')) {
                $table->decimal('delivery_fee', 8, 2)->default(0); // سعر التوصيل المحسوب
            }
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 8, 2)->default(0); // مجموع الوجبات
            }
            if (!Schema::hasColumn('orders', 'total')) {
                $table->decimal('total', 8, 2)->default(0); // الإجمالي الكلي
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};