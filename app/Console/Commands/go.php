<?php

namespace App\Console\Commands;

use App\Helpers\FootballParser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class go extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'go';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'parsing';

    /**
     * Execute the console command.
     */
    public function handle()
    {

//        dd(\auth()->user());

//       $role = Role::create(['title' => 'admin']);
//        $user = User::first();
        $role = Role::find(2);
        $role->update(['title' => 'admin']);
//        $user->roles()->attach($role->id);
//        $parser = new FootballParser();
//        $players = $parser->parseTeamPlayers('https://www.championat.com/football/_england/tournament/5467/teams/242821/pstat/');
    }
}
