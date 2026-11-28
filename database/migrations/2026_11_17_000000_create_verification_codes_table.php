<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_codes', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->index(); // a code can be sent to more than one channel
            $table->string('identifier'); // phone number or email address
            $table->string('channel', 20); // phone | email
            $table->string('code', 6);
            $table->string('type', 20); // register | reset
            $table->json('data')->nullable(); // store temp registration data
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index(['identifier', 'type']);
        });

        // Move still-valid codes from the old phone-only table, then remove it.
        if (Schema::hasTable('phone_verifications')) {
            DB::table('phone_verifications')
                ->where('expires_at', '>', now())
                ->orderBy('id')
                ->each(function ($row) {
                    DB::table('verification_codes')->insert([
                        'token' => (string) Str::uuid(),
                        'identifier' => $row->phone,
                        'channel' => 'phone',
                        'code' => $row->code,
                        'type' => $row->type,
                        'data' => $row->data,
                        'expires_at' => $row->expires_at,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ]);
                });

            Schema::dropIfExists('phone_verifications');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_codes');

        if (! Schema::hasTable('phone_verifications')) {
            Schema::create('phone_verifications', function (Blueprint $table) {
                $table->id();
                $table->string('phone');
                $table->string('code', 6);
                $table->string('type');
                $table->json('data')->nullable();
                $table->timestamp('expires_at');
                $table->timestamps();
            });
        }
    }
};
