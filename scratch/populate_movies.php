<?php
include '../db_connect.php';

$movies = [
    // English
    ['The Dark Knight', 'movie', 'Action', 2008, 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.', 'darkknight.jpg', 'https://www.netflix.com', 9.0, 'English'],
    ['Titanic', 'movie', 'Romance', 1997, 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.', 'titanic.jpg', 'https://www.hotstar.com', 7.9, 'English'],
    ['Avengers: Endgame', 'movie', 'Action', 2019, 'After the devastating events of Infinity War, the universe is in ruins.', 'endgame.jpg', 'https://www.hotstar.com', 8.4, 'English'],
    ['Pulp Fiction', 'movie', 'Thriller', 1994, 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', 'pulpfiction.jpg', 'https://www.netflix.com', 8.9, 'English'],
    ['The Matrix', 'movie', 'Action', 1999, 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.', 'matrix.jpg', 'https://www.netflix.com', 8.7, 'English'],

    // Tamil
    ['Ponniyin Selvan: I', 'movie', 'Action', 2022, 'Vandiyathevan sets out to cross the Chola land to deliver a message from the Crown Prince Aditha Karikalan.', 'ps1.jpg', 'https://www.primevideo.com', 7.9, 'Tamil'],
    ['Jai Bhim', 'movie', 'Thriller', 2021, 'When a tribal man is arrested for a case of alleged theft, his wife turns to a human-rights lawyer to help get justice.', 'jaibhim.jpg', 'https://www.primevideo.com', 8.8, 'Tamil'],
    ['Asuran', 'movie', 'Action', 2019, 'The teenage son of a multi-caste farmer kills a wealthy, upper-caste landlord.', 'asuran.jpg', 'https://www.primevideo.com', 8.4, 'Tamil'],
    ['Soorarai Pottru', 'movie', 'Action', 2020, 'Nedumaaran Rajangam "Maara" sets out to make the common man fly and in the process takes on the worlds most capital-intensive industry.', 'soorarai.jpg', 'https://www.primevideo.com', 8.7, 'Tamil'],
    ['Master', 'movie', 'Action', 2021, 'An alcoholic professor is sent to a juvenile school, where he clashes with a gangster who uses the children of the school for criminal activities.', 'master.jpg', 'https://www.primevideo.com', 7.8, 'Tamil'],

    // Telugu
    ['Pushpa: The Rise', 'movie', 'Action', 2021, 'Violence erupts between red sandalwood smugglers and the police in the Seshachalam forests of South India.', 'pushpa.jpg', 'https://www.primevideo.com', 7.6, 'Telugu'],
    ['Sita Ramam', 'movie', 'Romance', 2022, 'An orphan soldier, Lieutenant Ram, gets anonymous love letters from Sita Mahalakshmi.', 'sitaramam.jpg', 'https://www.primevideo.com', 8.6, 'Telugu'],
    ['Arjun Reddy', 'movie', 'Romance', 2017, 'A short-tempered house surgeon gets used to drugs and drinks when his girlfriend is forced to marry another person.', 'arjunreddy.jpg', 'https://www.netflix.com', 8.0, 'Telugu'],
    ['Jersey', 'movie', 'Action', 2019, 'A cricketer who quits the sport decides to revive his career in his late 30s.', 'jersey.jpg', 'https://www.netflix.com', 8.5, 'Telugu'],
    ['Eega', 'movie', 'Action', 2012, 'A murdered man is reincarnated as a housefly and seeks to avenge his death.', 'eega.jpg', 'https://www.hotstar.com', 7.7, 'Telugu'],

    // Hindi
    ['Dangal', 'movie', 'Action', 2016, 'Former wrestler Mahavir Singh Phogat and his two wrestler daughters struggle towards glory at the Commonwealth Games.', 'dangal.jpg', 'https://www.netflix.com', 8.3, 'Hindi'],
    ['3 Idiots', 'movie', 'Comedy', 2009, 'Two friends are searching for their long lost companion. They revisit their college days and recall the memories of their friend.', '3idiots.jpg', 'https://www.netflix.com', 8.4, 'Hindi'],
    ['Lagaan', 'movie', 'Action', 2001, 'The people of a small village in Victorian India stake their future on a game of cricket against their ruthless British rulers.', 'lagaan.jpg', 'https://www.netflix.com', 8.1, 'Hindi'],
    ['Brahmastra', 'movie', 'Action', 2022, 'This is the story of Shiva who sets out in search of love and self-discovery.', 'brahmastra.jpg', 'https://www.hotstar.com', 5.6, 'Hindi'],
    ['Dilwale Dulhania Le Jayenge', 'movie', 'Romance', 1995, 'When Raj meets Simran in Europe, it isn\'t love at first sight but when Simran moves to India for an arranged marriage, love blooms.', 'ddlj.jpg', 'https://www.primevideo.com', 8.0, 'Hindi'],

    // Kannada
    ['777 Charlie', 'movie', 'Action', 2022, 'Dharma is stuck in a rut with his negative and lonely lifestyle and spends each day in the comfort of his loneliness.', 'charlie.jpg', 'https://www.voot.com', 8.7, 'Kannada'],
    ['Vikrant Rona', 'movie', 'Thriller', 2022, 'Almost half a century ago, a remote village in the middle of a tropical rainforest starts witnessing a series of unexplainable events.', 'vikrantrona.jpg', 'https://www.hotstar.com', 7.0, 'Kannada'],
    ['Lucia', 'movie', 'Psychological', 2013, 'A man suffering from insomnia is tricked into buying a drug, Lucia, that makes his dreams come true.', 'lucia.jpg', 'https://www.netflix.com', 7.9, 'Kannada'],
    ['Kirik Party', 'movie', 'Comedy', 2016, 'Kirik Party is the story of a gang of mischievous students, led by the protagonist Karna.', 'kirikparty.jpg', 'https://www.voot.com', 8.2, 'Kannada'],
    ['Garuda Gamana Vrishabha Vahana', 'movie', 'Thriller', 2021, 'A sequence of events in Mangaladevi where the egos of two men, Shiva and Hari, lead to a violent conflict.', 'ggvv.jpg', 'https://www.zee5.com', 8.4, 'Kannada'],

    // Malayalam
    ['Drishyam', 'movie', 'Thriller', 2013, 'A man goes to extreme lengths to save his family from punishment after they commit an accidental crime.', 'drishyam.jpg', 'https://www.hotstar.com', 8.3, 'Malayalam'],
    ['Bangalore Days', 'movie', 'Comedy', 2014, 'Three cousins, Arjun, Kuttan and Divya, move to Bangalore where they find their lives changed.', 'bangaloredays.jpg', 'https://www.hotstar.com', 8.3, 'Malayalam'],
    ['Premam', 'movie', 'Romance', 2015, 'While George\'s first love turns out to be a disappointment, he finds love in another woman, Malar, a college lecturer.', 'premam.jpg', 'https://www.netflix.com', 8.3, 'Malayalam'],
    ['Lucifer', 'movie', 'Action', 2019, 'A political Godfather dies and a lot of thieves dressed up as politicians took over the rule.', 'lucifer.jpg', 'https://www.primevideo.com', 7.5, 'Malayalam'],
    ['Kumbalangi Nights', 'movie', 'Romance', 2019, 'The film revolves around four brothers who share a love-hate relationship with each other.', 'kumbalangi.jpg', 'https://www.primevideo.com', 8.6, 'Malayalam'],

    // Japanese
    ['Your Name', 'movie', 'Anime', 2016, 'Two strangers find themselves linked in a bizarre way. When a connection forms, will distance be the only thing to keep them apart?', 'yourname.jpg', 'https://www.netflix.com', 8.4, 'Japanese'],
    ['Princess Mononoke', 'movie', 'Anime', 1997, 'On a journey to find the cure for a Tatarigami curse, Ashitaka finds himself in the middle of a war between the forest gods and Tatara, a mining colony.', 'mononoke.jpg', 'https://www.netflix.com', 8.4, 'Japanese'],
    ['Demon Slayer: Mugen Train', 'movie', 'Anime', 2020, 'After a string of mysterious disappearances begin to plague a train, the Demon Slayer Corps\' efforts to exterminate the problem prove fruitless.', 'mugentrain.jpg', 'https://www.netflix.com', 8.2, 'Japanese'],
    ['Weathering with You', 'movie', 'Anime', 2019, 'A high-school boy who has run away to Tokyo befriends a girl who appears to be able to manipulate the weather.', 'weathering.jpg', 'https://www.netflix.com', 7.5, 'Japanese'],
    ['Akira', 'movie', 'Anime', 1988, 'A secret military project endangers Neo-Tokyo when it turns a biker gang member into a rampaging psychic psychopath.', 'akira.jpg', 'https://www.hulu.com', 8.0, 'Japanese'],
];

$stmt = $conn->prepare("INSERT IGNORE INTO content (title, type, category, release_year, description, poster_url, external_link, rating, language) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$count = 0;
foreach ($movies as $movie) {
    $stmt->bind_param("sssisssds", $movie[0], $movie[1], $movie[2], $movie[3], $movie[4], $movie[5], $movie[6], $movie[7], $movie[8]);
    if ($stmt->execute()) {
        $count++;
    }
}

echo "Successfully added $count movies across language categories.";
?>
