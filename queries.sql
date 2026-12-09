USE cape_bird_monitoring;

SELECT COUNT(*) AS total_observations
FROM bird_observations;

SELECT SUM(bird_count) AS total_birds
FROM bird_observations;

SELECT COUNT(DISTINCT species_name) AS unique_species
FROM bird_observations;

SELECT species_name, SUM(bird_count) AS total_birds
FROM bird_observations
GROUP BY species_name
ORDER BY total_birds DESC;

SELECT site, SUM(bird_count) AS total_birds
FROM bird_observations
GROUP BY site
ORDER BY total_birds DESC;