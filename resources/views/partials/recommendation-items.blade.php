@foreach ($items as $item)
    <x-recommendation-card :book="$item['book']" :score="$item['score']" />
@endforeach
