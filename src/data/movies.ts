export interface Movie {
  id: string;
  title: string;
  year: number;
  genre: string;
  director: string;
  synopsis: string;
  reviews: string[];
}

export const moviesData: Movie[] = [
  {
    id: "1",
    title: "Inception",
    year: 2010,
    genre: "sci-fi",
    director: "Christopher Nolan",
    synopsis: "A thief who steals corporate secrets through the use of dream-sharing technology.",
    reviews: ["Mind-bending masterpiece!", "Loved the visual effects.", "Too complicated for some."]
  },
  {
    id: "2",
    title: "The Dark Knight",
    year: 2008,
    genre: "action",
    director: "Christopher Nolan",
    synopsis: "When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.",
    reviews: ["Heath Ledger was incredible.", "Best superhero movie ever.", "Dark and thrilling."]
  },
  {
    id: "3",
    title: "Interstellar",
    year: 2014,
    genre: "sci-fi",
    director: "Christopher Nolan",
    synopsis: "A team of explorers travel through a wormhole in space in an attempt to ensure humanity's survival.",
    reviews: ["Emotional and scientifically amazing.", "Hans Zimmer's music is 10/10."]
  }
]