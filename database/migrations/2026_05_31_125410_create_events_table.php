<?php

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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');                                    // Название события
            $table->string('event_type');                               // Свадьба, Корпоратив, Концерт
            $table->string('theme')->nullable();                        // Тематика
            $table->dateTime('date');                                   // Дата проведения
            $table->string('location');                                 // Место проведения
            $table->integer('guests_count')->default(0);                // Кол-во гостей
            $table->decimal('budget', 12, 2)->default(0.00);            // Общий бюджет сделки
            $table->decimal('paid_amount', 12, 2)->default(0.00);       // Сколько клиент уже оплатил
            $table->text('manager_notes')->nullable();                  // Внутренние заметки менеджера
            $table->string('status')->default('planned');               // planned, active, finished
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
