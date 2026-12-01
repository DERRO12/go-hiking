#!/usr/bin/env bash
# Polite retry: one file at a time, long back-off on HTTP 429 (Wikimedia rate limit). Stops after ~25 minutes.
cd "$(dirname "$0")/../.."
end=$(( $(date +%s) + 1500 ))
while read k e url; do
  if [ "$k" = "video_hero" ]; then f="public/videos/murchison-falls.webm"; else f="public/images/photos/$k.$e"; fi
  [ -s "$f" ] && [ $(stat -c%s "$f") -gt 20000 ] && continue
  while [ $(date +%s) -lt $end ]; do
    code=$(curl -s -L -A "GoHikingSiteBuilder/1.0 (local build; one-off)" -o "$f.part" -w "%{http_code}" "$url")
    if [ "$code" = "200" ] && [ $(stat -c%s "$f.part") -gt 20000 ]; then mv "$f.part" "$f"; echo "OK $k"; sleep 8; break; fi
    rm -f "$f.part"; echo "wait $k $code"; sleep 60
  done
done < storage/app/photo-list.txt
echo "done: $(ls public/images/photos | wc -l) photos, video: $(ls public/videos 2>/dev/null | wc -l)"
