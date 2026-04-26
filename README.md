
<h3>Papildini .env failu ar šīm rindiņām.</h3>
<p>SPOONACULAR_API_KEY=016935445ada450a9e0a3f892049a1ce</p>
<p>SPOONACULAR_BASE_URL=https://api.spoonacular.com</p><hr>

<p>OPENAI_API_KEY= xd </p>
<p>OPENAI_MODEL=gpt-4.1-mini</p>
<p>OPENAI_BASE_URL=https://api.openai.com/v1z</p>

<p></p>

<h1>MysteryMeal.exe</h1>

<p>Parasts laravel projekts, kas izmanto lokālu datubāzi kā mysql, spoonticular api un gemini MI</p>

<h2>Kā (es) plānoju palaist šo projektu</h2>
<p>Pats es izmantoju laragon, cmder termināli lai izpildītu komandas un izveidot mysql datubāzi</p><br>

<p>Es sāku ar projekta klonēšanu caur termināli cmder laragon www mapē ar <i>git clone ...</i> komandu</p>
<p>Terminālī izpildot <i>cd DBProgMysteryMeal</i> dodos uz projekta mapi</p>
<p>Tākā tas ir laravel un nēsmu mainijis <b>git ignore</b> jāaizpilda <i>composer install</i> komanda un vēl pāris prikoli</p><br>

<p>Kamēr tas ielādē nepieciešamo, izpildu <i>code .</i> lai Visual Studio Code atvertu kodu.</p>
<p>VSC pārveido <b>.env example</b> uz <b>.env</b> un itkā var palikt nekas nemainīgs (runa iet par DB savienošanos) un palikt sqlite bet es parasti nomainu šīs koda rindiņas - </p>
<p>DB_CONNECTION=mysql</p>
<p>DB_HOST=127.0.0.1></p>
<p>DB_PORT=3306</p>
<p>DB_DATABASE=MysteryMeal</p>
<p>DB_USERNAME=root</p>
<p>DB_PASSWORD=</p><br>

<h2>Papildus jau env exaple var redzēt jaunus koda blokus saistītu ar spoonticual api un gemini. Tām ir nepieciešami api, kurus var dabūt ierakstot kautko kā Gemini api key un spoonticulat api key internetapārlūkā, bet noteikti būs nepieciešams reģistrēties...</h2>

<p>Tagad terminālī izpildu komandu <i>php artisan key:generate</i> lai piešķirtu <b>.env</b> failam APP_KEY</p><br>

<h3>Migrācijas</h3>
<p>Tagad svarīgi izpildīt terminālī ir <i>php artisan migreate</i> un piekrist izveidot DB</p>
<p>Pēc tam pietiek ar šīs komandas izpildīšanu <i>php artisan migrate:fresh --seed</i>, lai ievieotu jau iepiekš izveidotas receptes DatuBādē no seeder faila</p><br>

<p>Un visbeidzot jāizpilda <i>php artisan serve</i> lai palaistu pašu projektu un tad pēc noklusējuma vienēr dodos uz "http://127.0.0.1:8000/"</p><br>
