<footer>

    <a>Dit is de onze Footer!</a>
    <a>Appel</a>

    <button id="darkmode_button">Night</button>

</footer>
</body>
</html>

<style>

    footer {
        background-color: rgb(74, 74, 74);
        padding: 2vw;

        display: flex;  
        align-items: center;         
        justify-content: space-between;
    }

    footer > a {
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.5rem;
    }

    footer > a {
        color: white;
    }

    footer > button {
        background-color: transparent;
        border: 2px solid white;
        color: white;
        padding: 0.6vw 1.4vw;
        font-size: 1rem;
        border-radius: 2px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    footer > button:hover {
        background-color: white;
        color: black;
    }

</style>