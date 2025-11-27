<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ChannelsPageSettings;

class ChannelsPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChannelsPageSettings::updateOrCreate(
            ['id' => 1],
            [
                'heading' => 'Channels from Every Corner of the World',
                'description' => 'Access thousands of live TV channels from around the globe. Watch your favorite shows, sports, news, and entertainment in multiple languages. Experience the world of entertainment with crystal-clear HD quality on any device.',
                'video_url' => 'https://player.vimeo.com/video/916781453?h=2ef70cf25f',
                'image' => null,
                'status' => 'active'
            ]
        );
    }
}
