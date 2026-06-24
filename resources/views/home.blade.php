@extends('app')
@section('title')
    {{' | Home'}}
@endsection
@section('content')
    <main id="home" class="base">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <p>Welcome to the First Edition of <strong>Star Wars WorldCup!</strong>. This event is about playing a series of challenges competing for the glory of your country!
                        </p> <p>
                        Every game event will have specific details on how it will be played.</p> <p>Only the best 3 performances per country will be considered for the final standings.</p>
                        <ul class="bulleted">
                            <li>If the team has 3 or more players, each player may only do an event trial <strong>ONCE</strong>. Therefore, only <strong>one</strong> result per player is considered.</li>
                            <li>If a team has 2 players, each player may do up to <strong>two</strong> trials and out of those hypothetical 4 trials, the top 3 performances will be considered</li>
                            <li>If a team has a single player, then this player will need to play up to <strong>three</strong> trials, so that all 3 trials are considered.</li>
                        </ul>
                    <p>Players are not required to play every event.</p>

                    <p> For each event points will be distributed as follows:</p>
                    <ul class="padFixL">
                        <li>First place: <strong>1000 points</strong></li>
                        <li>Second place: <strong>700 points</strong></li>
                        <li>Third place: <strong>500 points</strong></li>
                        <li>Fourth place: <strong>400 points</strong></li>
                        <li>Fifth place: <strong>300 points</strong></li>
                        <li>Sixth place: <strong>250 points</strong></li>
                        <li>Seventh place: <strong>200 points</strong></li>
                        <li>Eight place: <strong>150 points</strong></li>
                        <li>Ninth place: <strong>100 points</strong></li>
                        <li>Tenth place and beyond: <strong>50 points</strong></li>
                    </ul>


                    <hr>
                    <p>The events will be played on <strong>Star Wars: Squadrons</strong> and <strong>X-Wing vs TIE Fighter</strong></p>


                    <hr>
                    <h2>General Rules</h2>
                    <ul class="bulleted">

                        <li>Once every player of every country has played, or the deadline has been reached, all players' trials will be sorted and points will be awarded (as per the list above).</li>
                        <li>For <span class="orange"> Squadrons</span> you will play at the highest difficulty: <span class="yellow"> <strong> Practice on Ace</strong>, <strong>Fleet Battles on Normal</strong> with no modifiers.</span></li>
                        <li>For <span class="cyan"> XvT</span> you will play in <strong>FLY SOLO</strong> with <span class="yellow"><strong>Hard difficulty</strong>, <strong>Randomize OFF</strong>, and <strong>Craft Collision ON</strong>.</span> <strong>Craft waves</strong> setting will vary according to event.</li>
                        <li>All trials must be spectated somehow by at least one other player. For timed events, a recording/VOD is required besides spectators (to double-check times).</li>
                    </ul>
                    <hr>
                    <h2>More details / FAQ</h2>
                    <ul class="bulleted">
                        <li>In the case of ties, the score will be awarded equally, even though the system may sort you on top or bottom. That is, in a top 3 tie, there would be 1st, 1st, 1st, and then 4th. So the three top players all get 1000 points, and 4th gets 400.</li>
                        <li>The race events may have DNF results. In this case, the players who finished the course will be placed on top of all the DNF using the lowest time as winning metric; and then DNF players will be sorted according to who lasted longer before timing out. </li>
                        <li>Also in races: Ship crashes and deaths do not end your trial. If you manage to resume the course before timing out, it is valid! If not, it is DNF.</li>
                        <li>DNF players still get ranked and in worst case scenario, get 50 points. No participation in an event (that is, failure to submit a result and/or video) will result in 0 points for that event.</li>
                        <li>In timed race events: The remaining time in the HUD will be taken as the deciding stat. I need VOD/recordings for measuring DNFs (and to measure the speedrun). Timed events will lack decimal precision, only down to seconds.</li>
                    </ul>
                    <hr>
                    <h2 class="mbot90">Standings</h2>
                    @if(count($newPaises))
                    @foreach($newPaises as $pais)
                        <ul id="single-game-title" class="single-game color-coded">

                        <style>
                            .color-coded li.{{ str_replace(" ", "_", $pais->nombre) }} {
                                background-color: #{{ $pais->colorA }};
                            @if($pais->colorA == "eaeaea")
                                color: #000;
                            @endif
                            }
                            .color-coded li.{{ str_replace(" ", "_", $pais->nombre) }} a {
                                border-color: #{{ $pais->colorC }};
                                background-color: #{{ $pais->colorC }}88;
                                color: #fff;
                            }
                            .color-coded li.{{ str_replace(" ", "_", $pais->nombre) }} a:hover {
                                box-shadow: 0 0 10px #000, 0 0 10px #{{ $pais->colorC }} inset;
                                text-shadow: 0 0 2px #fff;
                            }
                            .color-coded li.{{ str_replace(" ", "_", $pais->nombre) }} p::before, .color-coded li.{{ str_replace(" ", "_", $pais->nombre) }} h2::before {
                                border-color: #{{ $pais->colorB }} !important;
                            }
                        </style>
                        <li class="{{ str_replace(" ", "_", $pais->nombre) }}">
                            <img src="/images/countries/{{ $pais->imagen ?? "default.png" }}" alt="{{ $pais->nombre }}">
                            <h2>{{ $pais->nombre }} </h2>
                            <p class="no-lines points-right">{{ $pais->score }}<span class="no-margin">pts</span></p>
                        </li>

                    @endforeach
                            @else
                                <p>No players signed up yet.</p>
                    @endif
                    {{--
                    @if(count($standings))
                    <ul id="standings-table" class="color-coded mtop90">
                        @foreach($standings as $atleta)
                            <li class="{{ $atleta->color }}">
                                <img src="/images/athletes/{{ $atleta->imagen ?? "default.png"}}" alt="{{ $atleta->nombre }}">
                                <p class="atleta">{{ $atleta->nombre }}
                                    <span>{{ $atleta->integrantes }}</span>
                                    <img src="/images/{{ $atleta->integrantes == "" ? 'solo.jpg' : 'duo.jpg'}}" alt="{{ $atleta->integrantes == "" ? 'Solo Athlete' : 'Duo Team'}}" title="{{ $atleta->integrantes == "" ? "Solo Athlete" : "Duo Team"}}"></p>

                                <p class="evento-score"><strong>{{ $atleta->score ?? '0' }}</strong> <span>PTS</span></p>
                            </li>
                        @endforeach
                    </ul>
                    @else
                        <p>No athletes registered yet.</p>
                    @endif
--}}
                    <hr>


                </div>
            </div>
        </div>
    </main>
@endsection
