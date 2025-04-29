<script setup>
import { onMounted, onUnmounted, ref, toRaw, watch } from 'vue';

const props = defineProps(['options', 'firstOption', 'search', 'placeholder']);
const emits = defineEmits(['choice']);
const shownOptions = ref(props.options);
const open = ref(false);
const choice = ref(props.options.find((opt) => opt.selected));

watch (props, () => {
    shownOptions.value = props.options
});

function handleSearch (query) {
    shownOptions.value = props.options.filter((option) => {
        if (option.text.toLowerCase().includes(query.trim().toLowerCase())) {
            return option;
        }
    });
}

function select (id) {
    choice.value = [...props.options, props.firstOption].find((opt) => {
        return opt.id == id;
    });
    open.value = false;
    emits('choice', toRaw(choice.value));
}

onMounted(() => {
    const droppDown = document.getElementById('droppdown-container');
    document.addEventListener('click', handleClickOutside);
    onUnmounted(() => {
        document.removeEventListener('click', handleClickOutside);
    });

    function handleClickOutside(e) {
        if (!droppDown.contains(e.target)) {
            open.value = false;
        }
    }
});


</script>

<template>
    <div class="droppdown-container" id="droppdown-container">
        <div class="button">
            <div @click="open=!open" class="closed" :style="{borderColor: choice?.color ?? 'gray'}">{{ choice?.text ?? props?.firstOption?.text ?? props.placeholder }}</div>
        </div>
        <div v-if="open" class="droppDown" id="droppDown">
            <div class="search-container" v-if="props.search">
                <div class="search">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                    </svg>
                    <input type="text" @input="handleSearch($event.target.value)" placeholder="Sök..." autocomplete="off">
                </div>
            </div>
            <ul v-if="shownOptions.length > 0">
                <li v-if="props.firstOption" @click="select(props.firstOption.id)">{{ props.firstOption.text }}</li>
                <li v-for="option in shownOptions" :key="option" @click="select(option.id)" :style="{borderColor: option?.color ?? 'black'}">{{ option.text }} </li>
            </ul>
        </div>
    </div>
</template>

<style scoped>
    .droppdown-container {
        position: relative;
        width: 100%;
        height: fit-content;
    }
    .droppDown:not(.button){
        resize: vertical;
        box-sizing: border-box;
        position: absolute;
        width: 100%;
        height: fit-content;
        background-color: white;
        z-index: 1000;
        user-select: none;
        border: solid black 1px;
        border-radius: 0.5rem;
        box-shadow: 1px 6px 10px rgba(43, 43, 43, 0.222);
    }
    .button, .closed {
        user-select: none;
    }
    ul {
        padding: 0.5rem 0 0 0.5rem;
        overflow-y: auto;
        max-height: 70vh;
    }
    li, .closed {
        list-style-type: none;
        text-align: left;
        padding: 0.5em;
        padding-left: 1em;
        border-radius: 0.25em;
        border: 0.15em rgb(66, 100, 134) solid;
        cursor: pointer;
        margin-top: 0.45em;
        margin-left: 0.1em;
        margin-right: 0.1em;
        margin-bottom: 0.1em;
    }
    li {
        box-shadow: 0 2px 1px rgba(128, 128, 128, 0.232);
        transition: transform 500ms cubic-bezier(0.075, 0.82, 0.165, 1);
    }
    li:hover {
        transform: translateY(-1.5px);
    }
    li:last-child {
        margin-bottom: 1rem;
    }
    .closed {
        text-align: center;
        font-size: large;
        padding: 0.5em;
    }
    .search-container {
        width: calc(100%+1rem);
        box-shadow: 0px 5px 5px rgba(128, 128, 128, 0.244);
        padding-bottom: 1rem;
        margin-bottom: 0;
    }
    .search {
        display: flex;
        flex-direction: row;
        align-items: center;
        margin: auto;
        width: 80%;
        border-bottom: solid rgb(86, 86, 86) 2px;
    }
    .search svg {
        height: 1.2em;
        width: 1.2em;
        transform: translateY(0.3em);
        fill:  rgb(66, 100, 134);
    }
    .search input {
        font-size: large;
        width: 95%;
        padding: 1em;
        padding-right: 0;
        padding-left: 0.2em;
        padding-bottom: 0.1em;
        border: none;
        border-radius: 0;
    }
    .search input:focus {
        outline: none;
    }
</style>